<?php

namespace App\Controller;

use App\Entity\Game;
use App\Enum\GameStatus;
use App\Form\GameResultType;
use App\Service\TournamentBracketGenerator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/game')]
#[IsGranted('ROLE_USER')] // Sécurité de base
class GameController extends AbstractController
{
    #[Route('/{id}', name: 'app_game_show', methods: ['GET', 'POST'])]
    public function show(
        Game $game, 
        Request $request, 
        EntityManagerInterface $entityManager,
        TournamentBracketGenerator $bracketGenerator
    ): Response {
        $user = $this->getUser();

        if ($game->getPlayer1() !== $user && $game->getPlayer2() !== $user) {
            throw $this->createAccessDeniedException('Vous ne participez pas à ce match.');
        }

        $form = $this->createForm(GameResultType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            $result = $form->get('declaration')->getData(); 

            $declaredWinner = null;
            if ($result === 'win') {
                $declaredWinner = $user;
            } else {
                $declaredWinner = ($game->getPlayer1() === $user) ? $game->getPlayer2() : $game->getPlayer1();
            }

            if ($game->getPlayer1() === $user) {
                $game->setDeclaredWinnerByPlayer1($declaredWinner);
            } else {
                $game->setDeclaredWinnerByPlayer2($declaredWinner);
            }

            $p1Vote = $game->getDeclaredWinnerByPlayer1();
            $p2Vote = $game->getDeclaredWinnerByPlayer2();

            if ($p1Vote && $p2Vote) {
                if ($p1Vote === $p2Vote) {
                    $game->setWinner($p1Vote);
                    $game->setStatus(GameStatus::FINISHED);
                    
                    $entityManager->flush();
                    
                    // Faire avancer le vainqueur au tour suivant
                    $bracketGenerator->advanceWinner($game);
                    
                    // Vérifier si le tournoi est terminé
                    $bracketGenerator->checkTournamentCompletion($game->getTournament());
                    
                    $this->addFlash('success', 'Match validé ! Félicitations au vainqueur.');
                } else {
                    $game->setStatus(GameStatus::CONFLICT);
                    $this->addFlash('danger', 'Conflit détecté ! Un administrateur va trancher.');
                }
            } else {
                $this->addFlash('info', 'Votre résultat est enregistré. En attente de votre adversaire.');
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_game_show', ['id' => $game->getId()]);
        }

        return $this->render('game/show.html.twig', [
            'game' => $game,
            'form' => $form->createView(),
        ]);
    }
}