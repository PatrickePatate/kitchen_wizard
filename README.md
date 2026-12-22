# Kitchen Wizard

Application Laravel qui propose chaque jour à chaque utilisateur une entrée, un plat et un dessert, et les lui envoie par email, Telegram ou Discord.

## Stack

- PHP 8.5, Laravel 13, Octane (FrankenPHP)
- Livewire 3, Tailwind, Vite
- Scout + Meilisearch (recherche), Horizon + Redis (files), Sharp 9 (back-office `/sharp`)
- `laravel/ai` : extraction de recettes depuis une URL, classification des régimes

## Fonctionnement

| Heure | Tâche |
|-------|-------|
| 00:00 | `BuildDailyRecipeSelectionJob` : sélection du jour par utilisateur (`RecipeSelectorService` : saison, régime, pas de doublon sur 7 jours, Noël) |
| 08:30 | `SendRecipesSuggestionsToUsersJob` : envoi email / Telegram / Discord |
| quotidien | `model:prune` (sélections > 1 mois), sauvegardes |

Fonctionnalités : fil du jour (remplacement d'un plat, historique 7 jours), recherche filtrée, favoris, liste de courses agrégée, partage par lien, météo.

## Installation

```bash
composer install
npm install && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate
composer dev
```

## Commandes utiles

- `php artisan telegram:setup` : enregistre le webhook Telegram (nécessite `TELEGRAM_BOT_TOKEN` et `TELEGRAM_WEBHOOK_SECRET`)
- `php artisan recipes:calculate-seasonality`
- `php artisan recipes:classify-diet [--meal-type=all] [--force]`
- `php artisan test`

## Déploiement

Les assets (`public/build`) ne sont pas versionnés : lancer `npm ci && npm run build` à chaque déploiement.

`docker-compose up` : image FrankenPHP + Supervisor (Octane, Horizon, scheduler).
