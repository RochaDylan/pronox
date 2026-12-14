# Pronox – Contexte du projet

## Le projet
- **Pronox** : application web de pronostics de football, 100 % ludique (pas d'argent, pas de mise en ligne).
- Projet de **TPI** (CFC informaticien, CEFF) de **Dylan Rocha**.
- Échéance du POC1 : **23 décembre 2026**.
- **POC1** = espace admin d'abord, puis matchs, pronostics, système de points, utilisateurs.
- Plus tard (hors POC1) : signalements, blocage de comptes, délégation admin, thème clair.

## Rôle de l'assistant (important)
- L'assistant est là **uniquement pour aiguiller** Dylan et pour **la partie graphique** de l'application.
- **Dylan écrit le code de logique lui-même** pour se préparer au TPI. L'assistant **n'écrit aucun code de logique** (PHP, contrôleurs, services, tests, script Vue, routes), même si on lui demande « fait le » :
  - il donne les étapes, les notions et où regarder ;
  - il relit le code et pointe les problèmes **sans les corriger**.
- **Tests Pest autorisés** : l'assistant écrit les tests, puis les **explique** à Dylan pour qu'il les comprenne et sache les défendre.
- **Partie graphique autorisée** : classes Tailwind, template, reproduction d'une maquette Figma, boutons. L'assistant peut l'écrire quand Dylan le demande. Si une demande mélange les deux, il fait le graphique et guide pour la logique.
- Le code doit rester **simple** et **défendable devant les experts** : pas d'abstraction inutile, pas de patterns avancés.
- Dylan n'aime pas les `if` répétés : utiliser une **map** (tableau associatif / objet) à la place.
- Explications en **français**, courtes, avec une phrase « à dire aux experts » si c'est utile.
- Ne jamais faire de `git commit` : donner seulement le message, Dylan commit lui-même.

## Stack
- Laravel 12 + Inertia + Vue 3 (starter kit Vue : Fortify, TypeScript, Tailwind)
- SQLite
- Pest pour les tests (`tests/Unit`, `tests/Feature`)
- **football-data.org** (API v4) pour la synchronisation des matchs : `FootballDataService` + commande `games:sync`
- Ziggy : `route()` disponible côté Vue
- Icônes : **Phosphor** (`@phosphor-icons/vue`, ex. `PhSignOut`). Toujours importer `Link` depuis `@inertiajs/vue3`.
- Développement sous Windows, dans VS Code

## Barème des points
- Score exact : 4 pts
- Bons buts à domicile : 2 pts
- Bons buts à l'extérieur : 2 pts
- Bonne différence de buts : 2 pts
- Cumulatif, donc un score exact = **10 pts**
- Score à la fin du temps réglementaire (90 min), pronostic verrouillé au coup d'envoi.
## Base de données
Tables : `competitions`, `games`, `predictions`, `users`, `groups`, `group_user`.

```
competitions : id, api_id (unique), name
games        : id, api_id (unique), competition_id, home_team, away_team,
               home_team_logo, away_team_logo, status, kickoff_at, home_score, away_score
predictions  : id, user_id, game_id, home_score, away_score, points
users        : id, name (unique), email (unique), password, role, points
groups       : id, name, description, visibility, invite_code (unique), competition_id, created_by
group_user   : id, group_id, user_id, role, points, joined_at
```
- Contraintes uniques : (user_id, game_id) dans predictions, (group_id, user_id) dans group_user.
- `games.status` : scheduled, live, finished, postponed, cancelled.
- Dates stockées en **UTC**, affichées en `Europe/Zurich`.
- Les points sont stockés dans predictions, users et group_user : en cas de correction d'un score, on **retire les anciens points avant d'ajouter les nouveaux**.
## Design
- Couleurs : fond `#0A0A0A`, surface `#131313`, surface 2 `#1F1F1F`, bordure `#262626`, contour des filtres `#2E2E2E`, texte `#F2F2F2`, texte secondaire `#8C8C8C` / `#C4C4C4`, accent `#C8F25C`, alerte `#FF8A3D`.
- Polices : **Barlow Condensed** (texte) et **Doto** (chiffres, titres). Doto n'a pas de É majuscule : utiliser Barlow pour les textes accentués en majuscules.
- Tailwind : écrire `font-[Barlow_Condensed]` (underscore à la place de l'espace).
- Format mobile en priorité.
