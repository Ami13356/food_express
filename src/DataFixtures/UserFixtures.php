<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Comptes de test, un par rôle. Mot de passe commun : Passer123!
 */
class UserFixtures extends Fixture
{
    public const MOT_DE_PASSE = 'Passer123!';

    public function __construct(private readonly UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $data = [
            // [email, nom, téléphone, rôles, langue]
            ['admin@foodexpress.sn', 'Admin FoodExpress', '770000001', ['ROLE_ADMIN'], 'fr'],
            ['fatou@foodexpress.sn', 'Fatou Diop', '770000002', ['ROLE_RESTAURATEUR'], 'wo'],
            ['moussa@foodexpress.sn', 'Moussa Ndiaye', '770000003', ['ROLE_RESTAURATEUR'], 'fr'],
            ['cheikh@foodexpress.sn', 'Cheikh Ba', '770000004', ['ROLE_LIVREUR'], 'wo'],
            ['awa@foodexpress.sn', 'Awa Sarr', '770000005', [], 'wo'],
            ['ibrahima@foodexpress.sn', 'Ibrahima Fall', '770000006', [], 'fr'],
        ];

        foreach ($data as [$email, $nom, $telephone, $roles, $langue]) {
            $user = (new User())
                ->setEmail($email)
                ->setNom($nom)
                ->setTelephone($telephone)
                ->setRoles($roles)
                ->setLangue($langue);
            $user->setPassword($this->hasher->hashPassword($user, self::MOT_DE_PASSE));
            $manager->persist($user);
        }

        $manager->flush(); // une seule fois, après la boucle
    }
}
