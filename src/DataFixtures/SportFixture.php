<?php

namespace App\DataFixtures;

use App\Entity\Sport;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SportFixture extends Fixture
{
    public const SPORTS = [
        'football' => ['Football', 'Sport collectif joué avec un ballon rond.', 'Jeu avec 11 par équipe.'],
        'basketball' => ['Basketball', 'Sport collectif joué avec un ballon et un panier.', 'Jeu avec 5 par équipe.'],
        'rugby' => ['Rugby', 'Sport de contact avec un ballon ovale.', 'Jeu avec 15 par équipe.'],
        'tennis' => ['Tennis', 'Sport individuel (ou double) sur court.', 'Matchs en sets.'],
        'handball' => ['Handball', 'Sport collectif rapide avec un ballon à la main.', 'Jeu avec 7 par équipe.'],
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::SPORTS as $key => [$name, $description, $short]) {
            $sport = new Sport();
            $sport->setSportName($name);
            $sport->setDescription($description);
            $sport->setShortDescription($short);

            $manager->persist($sport);
            $this->addReference('sport_' . $key, $sport);
        }

        $manager->flush();
    }
}
