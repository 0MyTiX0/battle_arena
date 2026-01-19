<?php

namespace App\DataFixtures;

use App\Entity\Team;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\Persistence\ObjectManager as LegacyManager;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class TeamFixture extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [
            SportFixture::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $names = [
            'Les Aigles', 'Les Rapides', 'FC Horizon', 'Tigers', 'Rovers', 'Les Bleus', 'Red Storm',
            'Les Étoiles', 'Dynamiks', 'Olympia', 'Mountain FC', 'Seaside', 'City United', 'Rangers', 'Atlético Local'
        ];

        $sports = $manager->getRepository(\App\Entity\Sport::class)->findAll();

        for ($i = 0; $i < 15; $i++) {
            $team = new Team();
            $team->setName($names[$i]);
            $team->setNbplayer(mt_rand(5, 25));
            // pick a random sport from database (created by SportFixture)
            if (empty($sports)) {
                throw new \RuntimeException('No sports found, ensure SportFixture ran first');
            }
            $sport = $sports[array_rand($sports)];
            $team->setSport($sport);

            $team->setDescription('Description pour ' . $names[$i] . ': équipe d\'' . strtolower($sport->getSportName()) . '.');

            // Put a placeholder logo for some teams
            if (mt_rand(0, 1) === 1) {
                $team->setLogo('team-placeholder.svg');
            }

            $manager->persist($team);
        }

        $manager->flush();
    }
}
