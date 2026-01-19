<?php

namespace App\MessageHandler;

use App\Message\GenerateTournamentPdf;
use App\Repository\TournamentRepository;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Twig\Environment;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsMessageHandler]
class GenerateTournamentPdfHandler
{
    public function __construct(
        private TournamentRepository $tournamentRepository,
        private Environment $twig,
        #[Autowire('%kernel.project_dir%/public/downloads')] private string $downloadDir
    ) {}

    public function __invoke(GenerateTournamentPdf $message): void
    {
        $tournament = $this->tournamentRepository->find($message->getTournamentId());

        if (!$tournament) {
            return;
        }

        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($pdfOptions);

        $html = $this->twig->render('pdf/tournament_report.html.twig', [
            'tournament' => $tournament,
            'games' => $tournament->getGames()
        ]);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'tournament_' . $tournament->getId() . '.pdf';
        
        if (!is_dir($this->downloadDir)) {
            mkdir($this->downloadDir, 0777, true);
        }

        file_put_contents($this->downloadDir . '/' . $filename, $dompdf->output());
    }
}