<?php

namespace App\Controller\Admin;

use App\Entity\Tournament;
use App\Form\TournamentType;
use App\Repository\TournamentRepository;
use App\Service\TournamentBracketGenerator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/tournament')]
#[IsGranted('ROLE_ADMIN')]
class TournamentController extends AbstractController
{
    #[Route('/', name: 'admin_tournament_index', methods: ['GET'])]
    public function index(TournamentRepository $tournamentRepository): Response
    {
        $tournaments = $tournamentRepository->findBy([], ['startDate' => 'DESC']);

        return $this->render('admin/tournament/index.html.twig', [
            'tournaments' => $tournaments,
        ]);
    }

    #[Route('/new', name: 'admin_tournament_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $tournament = new Tournament();
        $form = $this->createForm(TournamentType::class, $tournament);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($tournament);
            $entityManager->flush();

            $this->addFlash('success', 'Le tournoi a été créé avec succès !');

            return $this->redirectToRoute('admin_tournament_index');
        }

        return $this->render('admin/tournament/new.html.twig', [
            'tournament' => $tournament,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_tournament_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Tournament $tournament, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TournamentType::class, $tournament);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le tournoi a été mis à jour avec succès !');

            return $this->redirectToRoute('admin_tournament_index');
        }

        return $this->render('admin/tournament/edit.html.twig', [
            'tournament' => $tournament,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_tournament_delete', methods: ['POST'])]
    public function delete(Request $request, Tournament $tournament, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$tournament->getId(), $request->request->get('_token'))) {
            $entityManager->remove($tournament);
            $entityManager->flush();

            $this->addFlash('success', 'Le tournoi a été supprimé avec succès !');
        }

        return $this->redirectToRoute('admin_tournament_index');
    }

    #[Route('/{id}/generate-bracket', name: 'admin_tournament_generate_bracket', methods: ['POST'])]
    public function generateBracket(Tournament $tournament, TournamentBracketGenerator $bracketGenerator): Response
    {
        try {
            $bracketGenerator->generateBracket($tournament);
            $this->addFlash('success', 'Les matchs ont été générés avec succès ! Le tournoi a démarré.');
        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur : ' . $e->getMessage());
        }

        return $this->redirectToRoute('admin_tournament_edit', ['id' => $tournament->getId()]);
    }
}
