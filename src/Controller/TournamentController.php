<?php

namespace App\Controller;

use App\Repository\TournamentRepository;
use Doctrine\ORM\EntityManagerInterface;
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

    #[Route('/{id}/register', name: 'app_tournament_register', methods: ['POST'])]
    public function register(int $id, TournamentRepository $tournamentRepository, EntityManagerInterface $entityManager): Response
    {
        $tournament = $tournamentRepository->find($id);

        if (!$tournament) {
            throw $this->createNotFoundException('Tournoi introuvable');
        }

        $user = $this->getUser();

        // Vérifications
        if ($tournament->getStatus()->value !== 'OPEN') {
            $this->addFlash('error', 'Les inscriptions pour ce tournoi sont fermées.');
            return $this->redirectToRoute('app_tournament_show', ['id' => $id]);
        }

        if ($tournament->getParticipants()->contains($user)) {
            $this->addFlash('warning', 'Vous êtes déjà inscrit à ce tournoi.');
            return $this->redirectToRoute('app_tournament_show', ['id' => $id]);
        }

        if ($tournament->getParticipants()->count() >= $tournament->getMaxPlayers()) {
            $this->addFlash('error', 'Ce tournoi est complet.');
            return $this->redirectToRoute('app_tournament_show', ['id' => $id]);
        }

        // Inscription
        $tournament->addParticipant($user);
        $entityManager->flush();

        $this->addFlash('success', 'Vous êtes maintenant inscrit au tournoi !');

        return $this->redirectToRoute('app_tournament_show', ['id' => $id]);
    }

    #[Route('/{id}/unregister', name: 'app_tournament_unregister', methods: ['POST'])]
    public function unregister(int $id, TournamentRepository $tournamentRepository, EntityManagerInterface $entityManager): Response
    {
        $tournament = $tournamentRepository->find($id);

        if (!$tournament) {
            throw $this->createNotFoundException('Tournoi introuvable');
        }

        $user = $this->getUser();

        if (!$tournament->getParticipants()->contains($user)) {
            $this->addFlash('warning', 'Vous n\'êtes pas inscrit à ce tournoi.');
            return $this->redirectToRoute('app_tournament_show', ['id' => $id]);
        }

        if ($tournament->getStatus()->value !== 'OPEN') {
            $this->addFlash('error', 'Les désinscriptions pour ce tournoi sont fermées.');
            return $this->redirectToRoute('app_tournament_show', ['id' => $id]);
        }

        // Désinscription
        $tournament->removeParticipant($user);
        $entityManager->flush();

        $this->addFlash('success', 'Vous vous êtes désinscrit du tournoi.');

        return $this->redirectToRoute('app_tournament_show', ['id' => $id]);
    }
}
