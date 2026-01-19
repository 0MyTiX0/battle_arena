<?php

namespace App\Controller\Admin;

use App\Entity\Game;
use App\Form\GameAdminType;
use App\Repository\GameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/game')]
#[IsGranted('ROLE_ADMIN')]
class GameController extends AbstractController
{
    #[Route('/', name: 'admin_game_index', methods: ['GET'])]
    public function index(GameRepository $gameRepository): Response
    {
        $conflicts = $gameRepository->findBy(['status' => 'CONFLICT']);
        
        $allGames = $gameRepository->findBy([], ['id' => 'DESC']);

        return $this->render('admin/game/index.html.twig', [
            'conflicts' => $conflicts,
            'games' => $allGames,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_game_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Game $game, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(GameAdminType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($game->getWinner() && $game->getStatus() === 'CONFLICT') {
                 $game->setStatus('FINISHED');
            }

            $entityManager->flush();

            $this->addFlash('success', 'Le match a été mis à jour par l\'arbitrage.');

            return $this->redirectToRoute('admin_game_index');
        }

        return $this->render('admin/game/edit.html.twig', [
            'game' => $game,
            'form' => $form->createView(),
        ]);
    }
    
    // Vous pouvez ajouter une route 'delete' si nécessaire, mais rarement utile pour un match
}