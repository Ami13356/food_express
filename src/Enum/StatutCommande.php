<?php

namespace App\Enum;

/**
 * Cycle de vie d'une commande (cahier des charges v2, section 6).
 * value = ce qui est stocké en base (ASCII, minuscules) ; label() = ce qui est affiché.
 */
enum StatutCommande: string
{
    case EN_ATTENTE = 'en_attente';
    case ACCEPTEE = 'acceptee';
    case EN_PREPARATION = 'en_preparation';
    case PRETE = 'prete';
    case EN_LIVRAISON = 'en_livraison';
    case LIVREE = 'livree';
    case ANNULEE = 'annulee';
    case REFUSEE = 'refusee';

    public function label(): string
    {
        return match ($this) {
            self::EN_ATTENTE => 'En attente',
            self::ACCEPTEE => 'Acceptée',
            self::EN_PREPARATION => 'En préparation',
            self::PRETE => 'Prête',
            self::EN_LIVRAISON => 'En livraison',
            self::LIVREE => 'Livrée',
            self::ANNULEE => 'Annulée',
            self::REFUSEE => 'Refusée',
        };
    }
}
