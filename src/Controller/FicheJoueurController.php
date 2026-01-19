<?php

namespace App\Controller;

use App\Entity\Player;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class FicheJoueurController extends AbstractController
{
    #[Route('/ficheJoueur', name: 'app_ficheJoueur')]
    public function index(Request $request): Response
    {
        // Création de 3 instances de Player
        $player1 = new Player();
        $player1->setLastname('Claude')
               ->setFirstname('Jean')
               ->setDateOfBirth(new \DateTime('1990-05-15'))
               ->setAdresse('123 Rue de la Paix, 75001 Paris')
               ->setLoremIpsum('Lorem ipsum dolor sit amet, consectetur adipiscing elit.');

        $player2 = new Player();
        $player2->setLastname('Martin')
               ->setFirstname('Marie')
               ->setDateOfBirth(new \DateTime('1985-03-22'))
               ->setAdresse('456 Avenue des Champs, 69000 Lyon')
               ->setLoremIpsum('Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.');

        $player3 = new Player();
        $player3->setLastname('Bernard')
               ->setFirstname('Pierre')
               ->setDateOfBirth(new \DateTime('1992-11-08'))
               ->setAdresse('789 Boulevard Saint-Germain, 33000 Bordeaux')
               ->setLoremIpsum('Ut enim ad minim veniam, quis nostrud exercitation ullamco.');

        $players = [$player1, $player2, $player3];


        $lastnameFilter = $request->query->get('lastname', '');
        if (!empty($lastnameFilter)) {
            $players = array_filter($players, function($player) use ($lastnameFilter) {
                return stripos($player->getLastname(), $lastnameFilter) !== false;
            });
        }

        
        return $this->render('fiche/ficheJoueur.html.twig', [
            'controller_name' => 'FicheController',
            'players' => $players,
            'lastnameFilter' => $lastnameFilter,
        ]);
    }
}
