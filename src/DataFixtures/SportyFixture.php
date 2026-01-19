<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;

class SportyFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // ensure we have a user to set as createdBy
        $userRepo = $manager->getRepository(User::class);
        $user = $userRepo->findOneBy([]);
        if (!$user) {
            $user = new User();
            $user->setEmail('fixtures@example.test');
            $user->setPassword('password');
            $manager->persist($user);
            $manager->flush();
        }

        for ($i = 1; $i <= 10; $i++) {
            $sporty = new \App\Entity\Sporty();
            $sporty->setName('Sporty ' . $i);
            $sporty->setHeight(mt_rand(150, 200) / 100);
            $sporty->setDescription('Description du sportif ' . $i);
            // shortDescription must be between 10 and 30 chars
            $sporty->setShortDescription('Sportif exemple ' . $i);
            $sporty->setWeight(mt_rand(60, 95));
            // set a date of birth between 1980 and 2004 to satisfy Major constraint
            $year = mt_rand(1980, 2004);
            $month = mt_rand(1, 12);
            $day = mt_rand(1, 28);
            $sporty->setDateOfBirth(new \DateTimeImmutable(sprintf('%04d-%02d-%02d', $year, $month, $day)));
            $sporty->setCreatedBy($user);

            $manager->persist($sporty);
        }

        $manager->flush();
    }
}
