<?php

namespace App\DataFixtures;

use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Enum\StatutCommande;
use App\Repository\Interface\PlatRepositoryInterface;
use App\Repository\Interface\UserRepositoryInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

/**
 * Quelques commandes dans des statuts différents, pour tester les écrans.
 * En production, les montants et le code de remise seront calculés par le service de commande.
 */
class CommandeFixtures extends Fixture implements DependentFixtureInterface
{
    private const FRAIS_LIVRAISON = 700;

    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly PlatRepositoryInterface $platRepository,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $data = [
            // [client, adresse et repère, statut, code de remise, [[plat, quantité], ...]]
            ['awa@foodexpress.sn', 'Mermoz, villa 12 · en face de la boulangerie', StatutCommande::EN_ATTENTE, '4827', [['Ceebu jën', 2]]],
            ['ibrahima@foodexpress.sn', 'Plateau, immeuble Kébé, 3e étage', StatutCommande::EN_PREPARATION, '1953', [['Yassa poulet', 1], ['Jus de bissap', 2]]],
            ['awa@foodexpress.sn', 'Mermoz, villa 12 · en face de la boulangerie', StatutCommande::EN_LIVRAISON, '7310', [['Dibi agneau (500 g)', 1], ['Jus de bouye', 1]]],
            ['ibrahima@foodexpress.sn', 'Plateau, immeuble Kébé, 3e étage', StatutCommande::LIVREE, '2604', [['Burger Teranga', 2], ['Fataya (x5)', 1]]],
        ];

        foreach ($data as [$email, $adresse, $statut, $code, $lignes]) {
            $commande = (new Commande())
                ->setClient($this->userRepository->findOneBy(['email' => $email]))
                ->setAdresseLivraison($adresse)
                ->setStatutCommande($statut)
                ->setCodeRemise($code)
                ->setFraisLivraison(self::FRAIS_LIVRAISON);

            $sousTotal = 0;
            foreach ($lignes as [$nomPlat, $quantite]) {
                $plat = $this->platRepository->findOneBy(['nom' => $nomPlat]);
                $commande->setRestaurant($plat->getRestaurant());
                $commande->addLigneCommande(
                    (new LigneCommande())
                        ->setPlat($plat)
                        ->setQuantite($quantite)
                        ->setPrixUnitaire($plat->getPrix())
                );
                $sousTotal += $quantite * $plat->getPrix();
            }

            $commande->setSousTotal($sousTotal)->setTotal($sousTotal + self::FRAIS_LIVRAISON);
            $manager->persist($commande); // les lignes suivent grâce à cascade persist
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [UserFixtures::class, PlatFixtures::class];
    }
}
