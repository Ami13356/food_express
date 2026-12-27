<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategorieFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach (['Sénégalais', 'Grillades', 'Fast-food', 'Boissons'] as $nom) {
            $manager->persist((new Categorie())->setNom($nom));
        }

        $manager->flush();
    }
}
