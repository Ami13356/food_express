<?php

namespace App\Repository\Impl;

use App\Entity\LigneCommande;
use App\Repository\Interface\LigneCommandeRepositoryInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LigneCommande>
 */
class LigneCommandeRepositoryImpl extends ServiceEntityRepository implements LigneCommandeRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LigneCommande::class);
    }
}
