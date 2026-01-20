<?php

namespace App\Service;

use App\Entity\Game;
use App\Entity\Tournament;
use App\Entity\User;
use App\Enum\GameStatus;
use App\Enum\TournamentStatus;
use Doctrine\ORM\EntityManagerInterface;

class TournamentBracketGenerator
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Génère tous les matchs du tournoi en créant un bracket à élimination directe
     */
    public function generateBracket(Tournament $tournament): void
    {
        // Vérifications
        if ($tournament->getStatus() !== TournamentStatus::OPEN) {
            throw new \Exception('Le tournoi doit être ouvert pour générer les matchs.');
        }

        $participants = $tournament->getParticipants()->toArray();
        $participantCount = count($participants);

        if ($participantCount < 2) {
            throw new \Exception('Il faut au moins 2 participants pour générer les matchs.');
        }

        // Mélanger aléatoirement les joueurs
        shuffle($participants);

        // Trouver la prochaine puissance de 2
        $totalSlots = $this->getNextPowerOfTwo($participantCount);
        
        // Calculer le nombre de tours nécessaires
        $totalRounds = (int) log($totalSlots, 2);

        // Compléter avec des byes (places vides) si nécessaire
        $slots = array_pad($participants, $totalSlots, null);

        // Générer tous les matchs pour chaque tour
        $currentRoundGames = [];
        
        // Premier tour : créer les matchs initiaux
        for ($i = 0; $i < $totalSlots / 2; $i++) {
            $player1 = $slots[$i * 2];
            $player2 = $slots[$i * 2 + 1];

            // Si les deux joueurs existent, créer le match
            if ($player1 && $player2) {
                $game = $this->createGame($tournament, $player1, $player2, 1);
                $currentRoundGames[] = $game;
            }
            // Si un seul joueur existe, il passe automatiquement au tour suivant
            elseif ($player1) {
                $currentRoundGames[] = $player1;
            } elseif ($player2) {
                $currentRoundGames[] = $player2;
            }
        }

        // Créer les matchs des tours suivants (sans joueurs, ils seront remplis au fur et à mesure)
        $currentRound = 2;
        $gamesInPreviousRound = $currentRoundGames;

        while ($currentRound <= $totalRounds) {
            $gamesInCurrentRound = [];
            $gamesNeeded = count($gamesInPreviousRound) / 2;

            for ($i = 0; $i < $gamesNeeded; $i++) {
                // Créer un match vide qui sera rempli quand les matchs précédents seront terminés
                $game = $this->createGame($tournament, null, null, $currentRound);
                $gamesInCurrentRound[] = $game;
            }

            $gamesInPreviousRound = $gamesInCurrentRound;
            $currentRound++;
        }

        // Marquer le tournoi comme démarré
        $tournament->setStatus(TournamentStatus::STARTED);
        
        $this->entityManager->flush();
    }

    /**
     * Trouve la prochaine puissance de 2 supérieure ou égale à n
     */
    private function getNextPowerOfTwo(int $n): int
    {
        return (int) pow(2, ceil(log($n, 2)));
    }

    /**
     * Crée un match entre deux joueurs
     */
    private function createGame(Tournament $tournament, ?User $player1, ?User $player2, int $round): Game
    {
        $game = new Game();
        $game->setTournament($tournament);
        $game->setRound($round);
        $game->setStatus(GameStatus::PENDING);
        $game->setScheduledAt(new \DateTimeImmutable());

        if ($player1) {
            $game->setPlayer1($player1);
        }
        if ($player2) {
            $game->setPlayer2($player2);
        }

        $this->entityManager->persist($game);

        return $game;
    }

    /**
     * Avance le vainqueur d'un match au tour suivant
     */
    public function advanceWinner(Game $finishedGame): void
    {
        $winner = $finishedGame->getWinner();
        if (!$winner) {
            return;
        }

        $tournament = $finishedGame->getTournament();
        $currentRound = $finishedGame->getRound();
        $nextRound = $currentRound + 1;

        // Trouver le prochain match dans le bracket
        $nextGame = $this->findNextGameInBracket($tournament, $finishedGame);

        if ($nextGame) {
            // Placer le vainqueur dans le prochain match
            if (!$nextGame->getPlayer1()) {
                $nextGame->setPlayer1($winner);
            } elseif (!$nextGame->getPlayer2()) {
                $nextGame->setPlayer2($winner);
            }

            $this->entityManager->flush();
        }
    }

    /**
     * Trouve le prochain match dans le bracket pour un match donné
     */
    private function findNextGameInBracket(Tournament $tournament, Game $currentGame): ?Game
    {
        $currentRound = $currentGame->getRound();
        $nextRound = $currentRound + 1;

        // Récupérer tous les matchs du round suivant
        $nextRoundGames = $this->entityManager->getRepository(Game::class)->findBy([
            'tournament' => $tournament,
            'round' => $nextRound
        ]);

        // Trouver le premier match avec une place libre
        foreach ($nextRoundGames as $game) {
            if (!$game->getPlayer1() || !$game->getPlayer2()) {
                return $game;
            }
        }

        return null;
    }

    /**
     * Vérifie si le tournoi est terminé
     */
    public function checkTournamentCompletion(Tournament $tournament): void
    {
        $games = $tournament->getGames();
        $allFinished = true;

        foreach ($games as $game) {
            if ($game->getStatus() !== GameStatus::FINISHED) {
                $allFinished = false;
                break;
            }
        }

        if ($allFinished && $games->count() > 0) {
            $tournament->setStatus(TournamentStatus::CLOSED);
            $this->entityManager->flush();
        }
    }
}
