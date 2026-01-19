<?php

namespace App\DataFixtures;

use App\Entity\Game;
use App\Entity\Tournament;
use App\Entity\User;
use App\Enum\GameStatus;
use App\Enum\TournamentStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // 1. Création de l'Admin
        $admin = new User();
        $admin->setEmail('admin@arena.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'password'));
        $manager->persist($admin);

        // 2. Création des 4 Joueurs
        $players = [];
        for ($i = 1; $i <= 4; $i++) {
            $user = new User();
            $user->setEmail("joueur$i@arena.com"); // Ex: joueur1@arena.com
            $user->setRoles(['ROLE_USER']);
            $user->setPassword($this->passwordHasher->hashPassword($user, 'password'));
            $manager->persist($user);
            $players[] = $user;
        }

        // 3. Création du Tournoi
        $tournament = new Tournament();
        $tournament->setName('Tournoi Test - Coupe des 4 Maisons');
        $tournament->setStartDate(new \DateTimeImmutable());
        $tournament->setEndDate((new \DateTimeImmutable())->modify('+1 month'));
        $tournament->setStatus(TournamentStatus::STARTED);
        $tournament->setMaxPlayers(4);
        $manager->persist($tournament);

        // 4. Création des Matchs (Demi-finales)
        
        // Match A : Joueur 1 vs Joueur 2
        $game1 = new Game();
        $game1->setTournament($tournament);
        $game1->setPlayer1($players[0]); // Joueur 1
        $game1->setPlayer2($players[1]); // Joueur 2
        $game1->setRound(1); // Demi-finale
        $game1->setStatus(GameStatus::PENDING);
        $game1->setScheduledAt(new \DateTimeImmutable());
        $manager->persist($game1);

        // Match B : Joueur 3 vs Joueur 4
        $game2 = new Game();
        $game2->setTournament($tournament);
        $game2->setPlayer1($players[2]); // Joueur 3
        $game2->setPlayer2($players[3]); // Joueur 4
        $game2->setRound(1); // Demi-finale
        $game2->setStatus(GameStatus::PENDING);
        $game2->setScheduledAt(new \DateTimeImmutable());
        $manager->persist($game2);

        $manager->flush();
    }
}
