<?php

namespace App\Controller;

use App\Repository\TournamentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/tournament')]
class TournamentController extends AbstractController
{
    #[Route('/', name: 'app_tournament_index', methods: ['GET'])]
    public function index(TournamentRepository $tournamentRepository): Response
    {
        $tournaments = $tournamentRepository->findBy([], ['startDate' => 'DESC']);

        return $this->render('tournament/index.html.twig', [
            'tournaments' => $tournaments,
        ]);
    }

    #[Route('/{id}', name: 'app_tournament_show', methods: ['GET'])]
    public function show(int $id, TournamentRepository $tournamentRepository): Response
    {
        $tournament = $tournamentRepository->find($id);

        if (!$tournament) {
            throw $this->createNotFoundException('Tournoi introuvable');
        }

        // Regrouper les matchs par tour
        $gamesByRound = [];
        foreach ($tournament->getGames() as $game) {
            $round = $game->getRound();
            if (!isset($gamesByRound[$round])) {
                $gamesByRound[$round] = [];
            }
            $gamesByRound[$round][] = $game;
        }
        
        // Trier par numéro de tour
        ksort($gamesByRound);

        return $this->render('tournament/show.html.twig', [
            'tournament' => $tournament,
            'gamesByRound' => $gamesByRound,
        ]);
    }
}
