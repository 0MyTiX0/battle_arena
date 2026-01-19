<?php

namespace App\MessageHandler;

use App\Message\GenerateTeamPdf;
use App\Repository\TeamRepository;
use App\Service\TeamPdfGenerator;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Psr\Log\LoggerInterface;

#[AsMessageHandler]
class GenerateTeamPdfMessageHandler
{
    public function __construct(
        private TeamRepository $teamRepository,
        private TeamPdfGenerator $pdfGenerator,
        private MailerInterface $mailer,
        private LoggerInterface $logger,
        private string $projectDir
    ) {}

    public function __invoke(GenerateTeamPdf $message): void
    {
        $team = $this->teamRepository->find($message->teamId);
        
        if (!$team) {
            $this->logger->error('Team not found for PDF generation', ['teamId' => $message->teamId]);
            return;
        }

        // Generate PDF and save to file
        $pdfContent = $this->pdfGenerator->generateTeamPdfContent($team);
        
        // Save PDF to storage
        $pdfDir = $this->projectDir . '/public/uploads/pdfs';
        if (!is_dir($pdfDir)) {
            mkdir($pdfDir, 0755, true);
        }
        
        $filename = 'team-' . $team->getId() . '-' . time() . '.pdf';
        $filepath = $pdfDir . '/' . $filename;
        
        file_put_contents($filepath, $pdfContent);
        
        $this->logger->info('Team PDF generated and saved', [
            'teamId' => $team->getId(),
            'filename' => $filename
        ]);

        // Send email with link to PDF
        $pdfUrl = 'http://127.0.0.1:8000/uploads/pdfs/' . $filename;
        
        $email = (new Email())
            ->from('noreply@example.com')
            ->to('user@email.com')
            ->subject('Fiche PDF générée pour ' . $team->getName())
            ->html(sprintf(
                '<p>La fiche PDF de l\'équipe <strong>%s</strong> a été générée avec succès.</p><p><a href="%s">Télécharger le PDF</a></p>',
                htmlspecialchars($team->getName()),
                htmlspecialchars($pdfUrl)
            ));

        $this->mailer->send($email);
        
        $this->logger->info('PDF notification email sent', ['teamId' => $team->getId()]);
    }
}
