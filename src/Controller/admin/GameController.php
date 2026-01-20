<?php

namespace App\Controller\Admin;

use App\Entity\Game;
use App\Enum\GameStatus;
use App\Form\GameAdminType;
use App\Repository\GameRepository;
use App\Service\TournamentBracketGenerator;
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
        $conflicts = $gameRepository->findBy(['status' => GameStatus::CONFLICT]);
        
        $allGames = $gameRepository->findBy([], ['id' => 'DESC']);

        return $this->render('admin/game/index.html.twig', [
            'conflicts' => $conflicts,
            'games' => $allGames,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_game_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request, 
        Game $game, 
        EntityManagerInterface $entityManager,
        TournamentBracketGenerator $bracketGenerator
    ): Response {
        $form = $this->createForm(GameAdminType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $wasConflict = $game->getStatus() === GameStatus::CONFLICT;
            
            if ($game->getWinner() && $wasConflict) {
                $game->setStatus(GameStatus::FINISHED);
            }

            $entityManager->flush();

            if ($wasConflict && $game->getWinner() && $game->getStatus() === GameStatus::FINISHED) {
                $bracketGenerator->advanceWinner($game);
                $bracketGenerator->checkTournamentCompletion($game->getTournament());
            }

            $this->addFlash('success', 'Le match a été mis à jour par l\'arbitrage.');

            return $this->redirectToRoute('admin_game_index');
        }

        return $this->render('admin/game/edit.html.twig', [
            'game' => $game,
            'form' => $form->createView(),
        ]);
    }
    

    #[Route('/admin/tournament/{id}/pdf', name: 'admin_tournament_pdf')]
    public function generatePdf(int $id, MessageBusInterface $bus): Response
    {
        $bus->dispatch(new GenerateTournamentPdf($id));

        $this->addFlash('success', 'La génération du PDF est lancée en fond ! Il sera disponible dans quelques secondes.');

        return $this->redirectToRoute('admin_game_index');
    }
}