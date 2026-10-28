<?php

namespace App\Enum;

enum StatutCommande: string
{
    case EN_ATTENTE = 'EN_ATTENTE';
    case EN_PREPARATION = 'EN_PREPARATION';
    case PRETE = 'PRÊTE';
    case EN_COURS_DE_LIVRAISON = 'EN_COURS_DE_LIVRAISON';
    case LIVREE = 'LIVRÉE';
    case ANNULEE = 'ANNULÉE';
}