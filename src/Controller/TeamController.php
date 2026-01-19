<?php

namespace App\Controller;

use App\Entity\Team;
use App\Message\GenerateTeamPdf;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Annotation\Route;

class TeamController extends AbstractController
{
    #[Route('/team/{id}', name: 'team_show', methods: ['GET'])]
    public function show(Team $team): Response
    {
        return $this->render('team/show.html.twig', [
            'team' => $team,
        ]);
    }

    #[Route('/team/{id}/pdf', name: 'team_pdf', methods: ['GET'])]
    public function pdf(Team $team, \Symfony\Component\HttpFoundation\Request $request, \App\Service\TeamPdfGenerator $pdfGenerator): Response
    {
        // allow forcing download via ?download=1
        $download = (bool) $request->query->get('download', false);

        return $pdfGenerator->generateTeamPdfResponse($team, $download);
    }

    #[Route('/team/{id}/pdf/async', name: 'team_pdf_async', methods: ['GET'])]
    public function pdfAsync(Team $team, MessageBusInterface $bus): Response
    {
        // Dispatcher le message pour génération asynchrone
        $bus->dispatch(new GenerateTeamPdf($team->getId()));

        $this->addFlash('success', sprintf(
            'La génération du PDF pour l\'équipe "%s" a été lancée. Vous recevrez un email à user@email.com avec le lien de téléchargement.',
            $team->getName()
        ));

        return $this->redirectToRoute('team_show', ['id' => $team->getId()]);
    }
}
