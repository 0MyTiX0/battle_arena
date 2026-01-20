# Système de Gestion des Tournois

## Fonctionnalités implémentées

### Pour les Administrateurs

**Création de tournois** (`/admin/tournament/new`)

- Nom du tournoi
- Dates de début et fin
- Nombre maximum de joueurs (doit être pair: 2, 4, 8, 16, 32, 64, 128...)
- Statut initial (OPEN, STARTED, CLOSED)

**Gestion des tournois** (`/admin/tournament`)

- Liste de tous les tournois
- Modification des tournois existants
- Suppression de tournois
- Visualisation des participants inscrits
- Nombre de matchs par tournoi

**Menu d'administration**

- Nouveau menu déroulant dans la navbar
- Accès à la gestion des matchs et des tournois

### Pour les Utilisateurs

**Consultation des tournois** (`/tournament`)

- Liste de tous les tournois avec leur statut
- Badge "Inscrit" si l'utilisateur est déjà participant
- Indication si le tournoi est complet

**Inscription aux tournois** (`/tournament/{id}`)

- Bouton d'inscription visible si le tournoi est ouvert
- Vérification automatique :
    - Tournoi ouvert (statut OPEN)
    - Places disponibles
    - Utilisateur non déjà inscrit
- Affichage du nombre de places restantes

**Désinscription**

- Bouton de désinscription pour les participants
- Possible uniquement si le tournoi est encore ouvert

**Affichage des participants**

- Liste complète des joueurs inscrits
- Nombre total de participants / maximum

## Routes ajoutées

### Admin

- `GET /admin/tournament` - Liste des tournois
- `GET /admin/tournament/new` - Formulaire de création
- `POST /admin/tournament/new` - Création d'un tournoi
- `GET /admin/tournament/{id}/edit` - Formulaire de modification
- `POST /admin/tournament/{id}/edit` - Modification d'un tournoi
- `POST /admin/tournament/{id}/delete` - Suppression d'un tournoi

### Utilisateurs

- `GET /tournament` - Liste des tournois
- `GET /tournament/{id}` - Détails d'un tournoi
- `POST /tournament/{id}/register` - Inscription
- `POST /tournament/{id}/unregister` - Désinscription

## Base de données

La relation many-to-many entre `Tournament` et `User` utilise la table `tournament_user` qui stocke :

- `tournament_id`
- `user_id`

Cette table est gérée automatiquement par Doctrine.

## Messages Flash

Le système utilise des messages flash pour informer l'utilisateur :

- **success** : Action réussie (inscription, désinscription, création)
- **error** : Erreur (tournoi complet, inscriptions fermées)
- **warning** : Avertissement (déjà inscrit, non inscrit)

## Validations

### Côté formulaire

- Nom du tournoi : minimum 3 caractères, maximum 255
- Nombre de joueurs : entre 2 et 128 (conseillé pair pour les brackets)
- Dates obligatoires

### Côté inscription

- Tournoi ouvert uniquement
- Places disponibles
- Pas de double inscription
- Authentification requise
