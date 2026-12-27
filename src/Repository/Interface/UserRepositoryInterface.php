<?php

namespace App\Repository\Interface;

use App\Entity\User;

/**
 * Contrat des requêtes sur User, injecté dans les services et les fixtures.
 * N'y ajouter que les méthodes réellement utilisées.
 */
interface UserRepositoryInterface
{
    public function find(mixed $id): ?object;

    /** @return User[] */
    public function findAll(): array;

    public function findOneBy(array $criteria, ?array $orderBy = null): ?object;
}
