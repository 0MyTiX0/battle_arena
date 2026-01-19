<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Sport;
use App\Form\SportType;

final class SportController extends AbstractController
{
    #[Route('/sport', name: 'app_sport')]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        $sport = new Sport();
        $form = $this->createForm(SportType::class, $sport);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($sport);
            $entityManager->flush();

            // Message de succès
            $this->addFlash('success', 'Le sport a été créé avec succès !');

            return $this->redirectToRoute('app_sport');
        }

        return $this->render('sport/addSport.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
