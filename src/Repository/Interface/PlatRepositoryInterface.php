<?php

namespace App\Repository\Interface;

use App\Entity\Plat;

/**
 * Contrat des requêtes sur Plat, injecté dans les services et les fixtures.
 * N'y ajouter que les méthodes réellement utilisées.
 */
interface PlatRepositoryInterface
{
    public function find(mixed $id): ?object;

    /** @return Plat[] */
    public function findAll(): array;

    public function findOneBy(array $criteria, ?array $orderBy = null): ?object;
}
