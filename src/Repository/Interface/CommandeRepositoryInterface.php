<?php

namespace App\Repository\Interface;

use App\Entity\Commande;

/**
 * Contrat des requêtes sur Commande, injecté dans les services et les fixtures.
 * N'y ajouter que les méthodes réellement utilisées.
 */
interface CommandeRepositoryInterface
{
    public function find(mixed $id): ?object;

    /** @return Commande[] */
    public function findAll(): array;

    public function findOneBy(array $criteria, ?array $orderBy = null): ?object;
}
