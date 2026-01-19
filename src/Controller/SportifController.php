<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Sporty;
use App\Form\SportifType;

final class SportifController extends AbstractController
{

    #[Route('/sportif', name: 'app_sportif')]
    public function index(): Response
    {
        return $this->render('sportif/sportif.html.twig', [
            'controller_name' => 'SportifController',
        ]);
    }

    #[Route('sportif/add-sporty', name: 'add_sporty')]

    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        
        $sporty = new Sporty();
        $form = $this->createForm(SportifType::class, $sporty);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $sporty->setCreatedBy($this->getUser());
            $entityManager->persist($sporty);
            $entityManager->flush();

            return $this->redirectToRoute('sportif_list');
        }

        return $this->render('sportif/addSporty.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('sportif/remove-sporty/{id}', name: 'remove_sporty')]

    public function remove(EntityManagerInterface $entityManager, int $id): Response
    {
        $sporty = $entityManager->getRepository(Sporty::class)->find($id);

        if (!$sporty) {
            throw $this->createNotFoundException(
                'No sporty found for id '.$id
            );
        }

        $this->denyAccessUnlessGranted('SPORTY_DELETE', $sporty);

        $entityManager->remove($sporty);
        $entityManager->flush();

        return new Response('Deleted sporty with id '.$id);
    }

    #[Route('sportif/edit-sporty/{id}', name: 'edit_sporty')]
    public function edit(EntityManagerInterface $entityManager, int $id): Response
    {
        $sporty = $entityManager->getRepository(Sporty::class)->find($id);

        if (!$sporty) {
            throw $this->createNotFoundException(
                'No sporty found for id '.$id
            );
        }

        $this->denyAccessUnlessGranted('SPORTY_EDIT', $sporty);

        $sporty->setName('Jean Claude Van Damme');
        $entityManager->flush();

        return new Response('Updated sporty with id '.$id);
    }

    #[Route('sportif/list', name:'sportif_list')]
    public function list(EntityManagerInterface $entityManager): Response
    {
        $sporties = $entityManager->getRepository(Sporty::class)->findAll();

        if (!$sporties) {
            throw $this->createNotFoundException(
                'No sporties found.'
            );
        }

        $names = array_map(function($sporty) {
            return $sporty->getName();
        }, $sporties);

        return new Response('Sporties: '.implode(', ', $names));
    }
}

