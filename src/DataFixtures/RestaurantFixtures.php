<?php

namespace App\DataFixtures;

use App\Entity\Restaurant;
use App\Enum\TypeRestaurant;
use App\Repository\Interface\UserRepositoryInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class RestaurantFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private readonly UserRepositoryInterface $userRepository)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $data = [
            // [nom, adresse, téléphone, type, vérifié, e-mail du restaurateur, description]
            ['Chez Tata Fatou', 'Médina, rue 11, Dakar', '338000001', TypeRestaurant::CUISINE_DE_QUARTIER, true, 'fatou@foodexpress.sn', 'Cuisine de quartier : plats du jour faits maison.'],
            ['Dibiterie Keur Ndiaye', 'Parcelles Assainies, Unité 15', '338000002', TypeRestaurant::CUISINE_DE_QUARTIER, true, 'moussa@foodexpress.sn', 'Dibi d\'agneau grillé au feu de bois.'],
            ['Teranga Burger', 'Mermoz, VDN, Dakar', '338000003', TypeRestaurant::FAST_FOOD, false, 'moussa@foodexpress.sn', 'Burgers, frites et jus locaux.'],
        ];

        foreach ($data as [$nom, $adresse, $telephone, $type, $verifie, $email, $description]) {
            $manager->persist(
                (new Restaurant())
                    ->setNom($nom)
                    ->setAdresse($adresse)
                    ->setTelephone($telephone)
                    ->setType($type)
                    ->setIsVerifie($verifie)
                    ->setDescription($description)
                    ->setRestaurateur($this->userRepository->findOneBy(['email' => $email]))
            );
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class];
    }
}
