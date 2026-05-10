# Application Web de Gestion de Notes Personnelles

Ce projet est une application web complète (fullstack) permettant à un utilisateur de s'authentifier et de gérer ses notes personnelles.

## Architecture Technique

- **Backend** : Laravel 11, API REST, Sanctum pour l'authentification, base de données SQLite.
- **Frontend** : React 18, Vite, React Router, Axios, Tailwind CSS v4.

## Prérequis

- PHP 8.2 ou supérieur
- Composer
- Node.js (v18 ou supérieur) et npm

## Installation et Lancement

### 1. Configuration du Backend (Laravel)

Ouvrez un terminal et placez-vous dans le dossier `backend` :

```bash
cd backend
```

Installez les dépendances PHP :
```bash
composer install
```

Configurez l'environnement :
*(Le fichier `.env` est déjà configuré pour utiliser SQLite et les bons paramètres CORS/Sanctum)*

Générez la clé d'application (si non fait) :
```bash
php artisan key:generate
```

Exécutez les migrations et le seeder (qui va créer la base SQLite et y insérer les données de test) :
```bash
php artisan migrate --seed
```
> Le seeder créera un utilisateur de test (`test@example.com` / `password`) et quelques notes d'exemple.

Lancez le serveur backend :
```bash
php artisan serve
```
L'API sera disponible sur `http://localhost:8000`.

### 2. Configuration du Frontend (React)

Ouvrez un nouveau terminal et placez-vous dans le dossier `frontend` :

```bash
cd frontend
```

Installez les dépendances npm :
```bash
npm install
```

Lancez le serveur de développement :
```bash
npm run dev
```
L'application sera accessible sur `http://localhost:5173`.

## Fonctionnalités

- **Authentification** : Inscription, Connexion, Déconnexion via Laravel Sanctum (Tokens).
- **Gestion des Notes (CRUD)** :
  - **Créer** : Titre (obligatoire), contenu (optionnel) et priorité (Basse, Moyenne, Haute).
  - **Lire** : Affichage sous forme de grille esthétique.
  - **Modifier** : Pré-remplissage du formulaire et mise à jour dynamique.
  - **Supprimer** : Confirmation avant suppression.
- **Interface Utilisateur** : Responsive, stylisée avec Tailwind CSS, retours visuels (toasts) pour chaque action, et gestion des états de chargement.
