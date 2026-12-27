# FoodExpress

Plateforme de commande de repas en ligne à Dakar, en wolof et en français.
Projet fil rouge · L3 GLRSA · ISM Dakar · Aminata CISSE

- Symfony 7.4, PHP 8.2+, Doctrine ORM, PostgreSQL 16
- GitFlow : `main`, `develop`, `feature/*`, un tag par fonctionnalité

## Installation après un clone

```bash
composer install
cp .env .env.local            # puis renseigner DATABASE_URL (jamais versionné)
composer aminatacisse:db:create
php bin/console doctrine:migrations:migrate
composer aminatacisse:fixtures:load
symfony local:server:start
```

Exemple de `DATABASE_URL` dans `.env.local` :

```
DATABASE_URL="postgresql://foodexpress:MOT_DE_PASSE@127.0.0.1:5432/food_express?serverVersion=16&charset=utf8"
```

Utiliser un utilisateur PostgreSQL dédié (pas `postgres`).

## Commandes personnalisées

| Commande | Rôle |
|---|---|
| `composer aminatacisse:db:create` | Supprime puis recrée la base |
| `composer aminatacisse:cache:clear` | Vide le cache |
| `composer aminatacisse:make:entity` | Crée ou modifie une entité |
| `composer aminatacisse:migration` | Génère puis exécute une migration |
| `composer aminatacisse:schema:validate` | Vérifie le mapping et la synchronisation avec la base |
| `composer aminatacisse:fixtures:load` | Charge les données de test |

## Architecture (méthode du cours)

```
URL → Router → Controller → ServiceInterface → RepositoryInterface → Doctrine → PostgreSQL
Réponse ← Twig ← render() ← Controller ← DTO ← Service ← entités
```

- `src/Repository/Interface/` : contrats des requêtes ; `src/Repository/Impl/` : implémentations (`extends ServiceEntityRepository`).
- `src/Trait/DateTimeTrait.php` : `createdAt` et `updatedAt` par callbacks `PrePersist` / `PreUpdate`.
- `src/Enum/` : backed enums, valeur en base (ASCII) et `label()` pour l'affichage.
- Montants en FCFA, toujours en entiers (`int`).

## Ordre des fixtures

L'ordre est déclaré avec `DependentFixtureInterface` :

1. `UserFixtures` et `CategorieFixtures` (aucune dépendance)
2. `RestaurantFixtures` (dépend des utilisateurs)
3. `PlatFixtures` (dépend des restaurants et des catégories)
4. `CommandeFixtures` (dépend des utilisateurs et des plats)

## Comptes de test

Mot de passe commun : `Passer123!`

| E-mail | Rôle |
|---|---|
| admin@foodexpress.sn | Administrateur |
| fatou@foodexpress.sn | Restaurateur (Chez Tata Fatou) |
| moussa@foodexpress.sn | Restaurateur (Dibiterie Keur Ndiaye, Teranga Burger) |
| cheikh@foodexpress.sn | Livreur |
| awa@foodexpress.sn | Client |
| ibrahima@foodexpress.sn | Client |

## Historique des versions

- **v0.1.0** : domaine initial (entités, enum, migration)
- **v0.2.0** : `User` sécurisé (UserInterface, mots de passe hachés), catégories communes, montants en FCFA entiers, `DateTimeTrait`, repositories Interface + Impl, provider entity, fixtures complètes
