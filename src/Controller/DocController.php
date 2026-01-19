<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DocController extends AbstractController
{
    #[Route('/docs', name: 'app_docs')]
    public function index(): Response
    {
        // Redirection vers la documentation API
        return $this->redirect('/api/docs');
    }
}