<?php

namespace App\Service;

use App\Entity\Team;
use Dompdf\Dompdf;
use Dompdf\Options;
use Twig\Environment;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

class TeamPdfGenerator
{
    private Environment $twig;
    private string $projectDir;

    public function __construct(Environment $twig, string $projectDir)
    {
        $this->twig = $twig;
        $this->projectDir = $projectDir;
    }

    public function generateTeamPdfResponse(Team $team, bool $download = false): Response
    {
        $logoData = null;
        if ($team->getLogo()) {
            $logoPath = $this->projectDir . '/public/assets/upload/teams/' . $team->getLogo();
            if (file_exists($logoPath)) {
                $type = mime_content_type($logoPath) ?: 'image/png';
                $data = base64_encode(file_get_contents($logoPath));
                $logoData = 'data:' . $type . ';base64,' . $data;
            }
        }

        $html = $this->twig->render('team/pdf.html.twig', [
            'team' => $team,
            'logoData' => $logoData,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $output = $dompdf->output();

        $filename = preg_replace('/[^a-z0-9\-_\.]/i', '-', strtolower($team->getName() ?? 'team')) . '.pdf';

        $disposition = $download ? ResponseHeaderBag::DISPOSITION_ATTACHMENT : ResponseHeaderBag::DISPOSITION_INLINE;

        $response = new Response($output, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $filename . '"',
        ]);

        return $response;
    }

    public function generateTeamPdfContent(Team $team): string
    {
        $logoData = null;
        if ($team->getLogo()) {
            $logoPath = $this->projectDir . '/public/assets/upload/teams/' . $team->getLogo();
            if (file_exists($logoPath)) {
                $type = mime_content_type($logoPath) ?: 'image/png';
                $data = base64_encode(file_get_contents($logoPath));
                $logoData = 'data:' . $type . ';base64,' . $data;
            }
        }

        $html = $this->twig->render('team/pdf.html.twig', [
            'team' => $team,
            'logoData' => $logoData,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}
