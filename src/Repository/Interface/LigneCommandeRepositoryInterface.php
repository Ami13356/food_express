<?php

namespace App\Repository\Interface;

use App\Entity\LigneCommande;

/**
 * Contrat des requêtes sur LigneCommande, injecté dans les services et les fixtures.
 * N'y ajouter que les méthodes réellement utilisées.
 */
interface LigneCommandeRepositoryInterface
{
    public function find(mixed $id): ?object;

    /** @return LigneCommande[] */
    public function findAll(): array;

    public function findOneBy(array $criteria, ?array $orderBy = null): ?object;
}
