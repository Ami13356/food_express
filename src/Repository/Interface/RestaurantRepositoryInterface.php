<?php

namespace App\Repository\Interface;

use App\Entity\Restaurant;

/**
 * Contrat des requêtes sur Restaurant, injecté dans les services et les fixtures.
 * N'y ajouter que les méthodes réellement utilisées.
 */
interface RestaurantRepositoryInterface
{
    public function find(mixed $id): ?object;

    /** @return Restaurant[] */
    public function findAll(): array;

    public function findOneBy(array $criteria, ?array $orderBy = null): ?object;
}
