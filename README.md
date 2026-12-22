# Pronox

Application web de pronostics de football, 100 % ludique (sans argent).
Les joueurs pronostiquent les scores des matchs, gagnent des points et se comparent dans des classements et des groupes privés ou publics. Un espace administrateur permet de gérer les matchs, les utilisateurs, les groupes et les compétitions.

Projet réalisé dans le cadre du TPI blanc.

---

## Technologies

| Partie | Outil |
|---|---|
| Back-end | Laravel 12 (PHP 8.4) |
| Front-end | Vue 3 + TypeScript, Inertia.js 2, Tailwind CSS 3 |
| Base de données | SQLite |
| Tests | Pest 3 |
| Données des matchs | API football-data.org v4 |

---

## 1. Prérequis

Il faut installer ces outils sur la machine **avant** de récupérer le projet.

| Outil | Version | Téléchargement | Vérifier avec |
|---|---|---|---|
| PHP | 8.4 ou plus | https://www.php.net/downloads (inclus dans [Laravel Herd](https://herd.laravel.com)) | `php -v` |
| Composer | 2.x | https://getcomposer.org/download (inclus dans [Laravel Herd](https://herd.laravel.com)) | `composer -V` |
| Node.js (avec npm) | 20 ou plus | https://nodejs.org/fr/download | `node -v` et `npm -v` |
| Git | Dernière version | https://git-scm.com/downloads | `git --version` |
| Laravel Herd | Dernière version | https://herd.laravel.com | — |

### installation : Laravel Herd

1. Télécharger et installer **Laravel Herd** : https://herd.laravel.com
2. Herd installe automatiquement **PHP** et **Composer**.
3. Installer **Node.js** (version LTS) : https://nodejs.org
4. Installer **Git** : https://git-scm.com
5. Fermer puis rouvrir le terminal, et vérifier les versions avec les commandes du tableau ci-dessus.

## 2. Récupérer le projet

```bash
git clone https://github.com/RochaDylan/pronox.git pronox
cd pronox
```

---

## 3. Installer les dépendances

```bash
composer install
npm install
```

---

## 4. Configurer l'environnement

### 4.1 Créer le fichier `.env`

Dans votre terminal du projet sur VS Code :
```
copy .env.example .env
```

### 4.2 Générer la clé de l'application

```bash
php artisan key:generate
```

### 4.3 Clé de l'API football-data.org

Les matchs viennent de l'API **football-data.org**. Il faut une clé gratuite :

1. Créer un compte sur https://www.football-data.org/client/register
2. La clé arrive par e-mail.
3. La copier dans le fichier `.env` :
   ```env
   FOOTBALL_DATA_KEY=ta_cle_ici
   ```

> ⚠️ La clé doit être dans le `.env` **avant** l'étape 5 : `php artisan migrate --seed` importe aussi les matchs depuis l'API.
   
---

## 5. Créer la base de données

Le projet utilise **SQLite** : la base est un simple fichier, il n'y a pas de serveur à installer.

Vérifier que le fichier `.env` contient :
```env
DB_CONNECTION=sqlite
```

Créer le fichier de la base (s'il n'existe pas encore) :

Dans votre terminal du projet sur VS Code :
```powershell
New-Item database/database.sqlite -ItemType File
```

Créer les tables, importer les matchs depuis l'API et ajouter les données de test :
```bash
php artisan migrate --seed
```

---

## 6. Mettre à jour les matchs (facultatif)

Les matchs sont déjà importés par `php artisan migrate --seed`. Pour les mettre à jour plus tard (nouveaux scores, nouveaux matchs) :

```bash
php artisan games:sync
```

---

## 7. Lancer l'application

```bash
composer run dev
```

Cette commande lance en même temps le serveur Laravel et Vite.

### Ouvrir l'application

Aller sur **http://localhost:8000** dans le navigateur.

---

## 8. Comptes de test

Après `php artisan migrate --seed`, ces comptes existent :

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | admin@pronox.com | `admin` |
| Joueur | dylan@pronox.com | `dylan` |

On peut aussi créer un nouveau compte joueur depuis la page d'inscription.

---

## 9. Lancer les tests

Les tests ont besoin des fichiers compilés par Vite. Si `composer run dev` n'est pas lancé, compiler d'abord :
```bash
npm run build
```

Puis :
```bash
php artisan test
```

Pour voir la couverture de code (il faut l'extension **Xdebug**) :

Dans votre terminal du projet sur VS Code :
```powershell
$env:XDEBUG_MODE='coverage'; php artisan test --coverage
```
---

## Résumé des commandes

```bash
git clone https://github.com/RochaDylan/pronox.git pronox
cd pronox
composer install
npm install
copy .env.example .env
php artisan key:generate
# ajouter la clé API dans .env (FOOTBALL_DATA_KEY)
New-Item database/database.sqlite -ItemType File
php artisan migrate --seed
composer run dev
```

Puis ouvrir http://localhost:8000.
