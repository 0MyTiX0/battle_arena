# 🏆 Battle Arena

Une plateforme web de gestion de tournois gaming développée avec Symfony 7, permettant l'organisation de compétitions en bracket à élimination directe avec système de résolution de conflits.

## 📋 Fonctionnalités

### Pour les joueurs
- 🎮 **Inscription aux tournois** : Rejoignez des compétitions ouvertes
- ⚔️ **Gestion des matchs** : Déclarez vos résultats après chaque partie
- 🏅 **Suivi en temps réel** : Consultez l'avancement des brackets et vos adversaires
- 👤 **Profil utilisateur** : Système d'authentification sécurisé

### Pour les administrateurs
- 🏆 **Création de tournois** : Configuration complète (nom, dates, nombre de participants)
- 📊 **Génération de brackets** : Création automatique des arbres d'élimination
- ⚖️ **Arbitrage** : Résolution des conflits lorsque les déclarations divergent
- 📈 **Tableau de bord** : Vue d'ensemble des matchs et tournois en cours

## 🛠️ Technologies utilisées

### Backend
- **Symfony 7.x** - Framework PHP
- **Doctrine ORM** - Gestion base de données
- **API Platform** - API REST
- **Lexik JWT** - Authentification token
- **Messenger** - Gestion messages asynchrones

### Frontend
- **Twig** - Moteur de templates
- **Bootstrap 5.3** - Framework CSS
- **Bootstrap Icons** - Iconographie
- **Google Fonts (Poppins)** - Typographie moderne
- **CSS personnalisé** - Gradients et animations

### Base de données
- **MySQL 8.0** - Base de données relationnelle

## 📦 Installation

### Prérequis
- PHP 8.4.15 ou supérieur
- Composer
- MySQL 8.0
- Node.js et npm (optionnel pour les assets)

### Étapes d'installation

1. **Cloner le repository**
```bash
git clone <votre-repo>
cd battle_arena
```

2. **Installer les dépendances PHP**
```bash
composer install
```

3. **Configurer la base de données**
Créer un fichier `.env.local` :
```env
DATABASE_URL="mysql://user:password@127.0.0.1:3306/battle_arena"
```

4. **Créer la base de données**
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

5. **Générer les clés JWT** (si nécessaire)
```bash
php bin/console lexik:jwt:generate-keypair
```

6. **Charger les fixtures** (optionnel)
```bash
php bin/console doctrine:fixtures:load
```

7. **Lancer le serveur de développement**
```bash
symfony server:start
```

L'application sera accessible sur `http://localhost:8000`

## 🗄️ Structure de la base de données

### Entités principales

#### User
- `id` : Identifiant unique
- `email` : Email de connexion (unique)
- `password` : Mot de passe haché
- `roles` : Rôles (ROLE_USER, ROLE_ADMIN)

#### Tournament
- `id` : Identifiant unique
- `name` : Nom du tournoi
- `startDate` / `endDate` : Dates de début/fin
- `maxPlayers` : Nombre maximum de joueurs (puissance de 2)
- `status` : Statut (OPEN, STARTED, CLOSED)
- Relations : `participants` (ManyToMany avec User), `games` (OneToMany)

#### Game
- `id` : Identifiant unique
- `player1` / `player2` : Joueurs du match
- `winner` : Vainqueur du match
- `declaredWinnerByPlayer1` / `declaredWinnerByPlayer2` : Votes des joueurs
- `status` : Statut (PENDING, WAITING_VALIDATION, CONFLICT, FINISHED)
- `round` : Numéro du tour
- `tournament` : Tournoi associé

## 🎯 Guide d'utilisation

### Création d'un compte
1. Cliquez sur "Inscription" dans la navbar
2. Renseignez email, mot de passe et type de compte
3. Connectez-vous avec vos identifiants

### Participer à un tournoi
1. Accédez à la liste des tournois
2. Sélectionnez un tournoi "Ouvert"
3. Cliquez sur "S'inscrire"
4. Attendez que l'administrateur génère le bracket

### Jouer un match
1. Une fois le bracket généré, consultez vos matchs
2. Après avoir joué, déclarez le vainqueur
3. Si l'adversaire confirme, le match est validé
4. En cas de désaccord, un admin arbitre

### Administration (ROLE_ADMIN uniquement)

#### Créer un tournoi
1. Menu Administration > Gestion des tournois
2. Cliquer sur "Créer un tournoi"
3. Remplir le formulaire (nombre de joueurs = puissance de 2)
4. Enregistrer

#### Générer le bracket
1. Ouvrir le tournoi
2. Attendre un minimum de 2 participants
3. Cliquer sur "Générer le bracket et démarrer"
4. Les matchs sont créés automatiquement

#### Résoudre un conflit
1. Menu Administration > Gestion des matchs
2. Les conflits apparaissent en rouge
3. Cliquer sur "Trancher"
4. Désigner le vainqueur officiel

## 🎨 Design System

### Variables CSS
```css
--primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
--success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
--dark-gradient: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
--warning-gradient: linear-gradient(135deg, #F2994A 0%, #F2C94C 100%);
--danger-gradient: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
```

### Composants principaux
- **hero-section** : Section d'en-tête avec gradient
- **page-header** : Bandeau de titre de page
- **stats-card** : Carte de statistique
- **tournament-card** : Carte de tournoi
- **match-card** : Carte de match
- **player-badge** : Badge de joueur
- **vs-badge** : Badge VS pour les affrontements
- **pulse** : Animation de pulsation pour les éléments urgents

## 🔐 Sécurité

- **Hashage des mots de passe** : Bcrypt natif Symfony
- **Protection CSRF** : Tokens sur tous les formulaires
- **Validation des données** : Contraintes Doctrine + Form validation
- **Roles hiérarchiques** : ROLE_USER < ROLE_ADMIN
- **JWT** : Authentification API sécurisée

## 🧪 Tests

Lancer les tests PHPUnit :
```bash
php bin/phpunit
```

## 📝 Enum utilisés

### GameStatus
- `PENDING` : Match en attente
- `WAITING_VALIDATION` : En attente de validation
- `CONFLICT` : Déclarations contradictoires
- `FINISHED` : Match terminé

### TournamentStatus
- `OPEN` : Inscriptions ouvertes
- `STARTED` : Tournoi en cours
- `CLOSED` : Tournoi terminé

## 🚀 Déploiement

Pour un déploiement en production :

1. Configurer les variables d'environnement
2. Optimiser Composer : `composer install --no-dev --optimize-autoloader`
3. Vider et réchauffer le cache : `php bin/console cache:clear --env=prod`
4. Migrer la base de données : `php bin/console doctrine:migrations:migrate --no-interaction`
5. Configurer le serveur web (Apache/Nginx)

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer :
1. Forkez le projet
2. Créez une branche feature (`git checkout -b feature/AmazingFeature`)
3. Committez vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Pushez vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 📄 Licence

Ce projet est sous licence MIT.

## 👨‍💻 Auteur

Développé avec ❤️ pour Battle Arena

## 📞 Support

Pour toute question ou problème :
- Ouvrir une issue sur GitHub
- Contacter l'équipe de développement

---

**Battle Arena** © 2026 - La plateforme de tournois gaming 🏆
