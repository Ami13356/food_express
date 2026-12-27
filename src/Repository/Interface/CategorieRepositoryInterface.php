<?php

namespace App\Repository\Interface;

use App\Entity\Categorie;

/**
 * Contrat des requêtes sur Categorie, injecté dans les services et les fixtures.
 * N'y ajouter que les méthodes réellement utilisées.
 */
interface CategorieRepositoryInterface
{
    public function find(mixed $id): ?object;

    /** @return Categorie[] */
    public function findAll(): array;

    public function findOneBy(array $criteria, ?array $orderBy = null): ?object;
}
