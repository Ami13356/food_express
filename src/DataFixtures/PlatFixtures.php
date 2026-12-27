<?php

namespace App\DataFixtures;

use App\Entity\Plat;
use App\Repository\Interface\CategorieRepositoryInterface;
use App\Repository\Interface\RestaurantRepositoryInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PlatFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(
        private readonly RestaurantRepositoryInterface $restaurantRepository,
        private readonly CategorieRepositoryInterface $categorieRepository,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $data = [
            // [restaurant, catégorie, nom, description, prix FCFA, plat du jour]
            ['Chez Tata Fatou', 'Sénégalais', 'Ceebu jën', 'Riz au poisson et légumes', 2500, true],
            ['Chez Tata Fatou', 'Sénégalais', 'Yassa poulet', 'Oignons, citron, riz blanc', 2000, false],
            ['Chez Tata Fatou', 'Sénégalais', 'Mafé bœuf', 'Sauce arachide maison', 2000, false],
            ['Chez Tata Fatou', 'Boissons', 'Jus de bissap', '50 cl, bien frais', 500, false],
            ['Dibiterie Keur Ndiaye', 'Grillades', 'Dibi agneau (500 g)', 'Oignons, moutarde, pain', 3500, true],
            ['Dibiterie Keur Ndiaye', 'Grillades', 'Brochettes de bœuf', '4 brochettes et frites', 2500, false],
            ['Dibiterie Keur Ndiaye', 'Boissons', 'Jus de bouye', '50 cl', 500, false],
            ['Teranga Burger', 'Fast-food', 'Burger Teranga', 'Bœuf, fromage, sauce maison', 3500, false],
            ['Teranga Burger', 'Fast-food', 'Fataya (x5)', 'Beignets farcis au poisson', 1000, false],
            ['Teranga Burger', 'Boissons', 'Jus de gingembre', '50 cl', 500, false],
        ];

        foreach ($data as [$restaurant, $categorie, $nom, $description, $prix, $platDuJour]) {
            $manager->persist(
                (new Plat())
                    ->setRestaurant($this->restaurantRepository->findOneBy(['nom' => $restaurant]))
                    ->setCategorie($this->categorieRepository->findOneBy(['nom' => $categorie]))
                    ->setNom($nom)
                    ->setDescription($description)
                    ->setPrix($prix)
                    ->setIsPlatDuJour($platDuJour)
            );
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [RestaurantFixtures::class, CategorieFixtures::class];
    }
}
