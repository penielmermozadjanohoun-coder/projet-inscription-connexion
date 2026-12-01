# Projet Laravel – Inscription et Connexion

## 1. Présentation du projet

Ce projet est une application web développée avec le framework Laravel. Il permet à un utilisateur de créer un compte, de se connecter et d'accéder à un tableau de bord personnalisé.

## 2. Fonctionnalités

- Inscription avec nom, adresse e-mail, mot de passe et confirmation du mot de passe.
- Vérification des informations saisies.
- Enregistrement des utilisateurs dans une base de données MySQL.
- Hachage des mots de passe avant leur enregistrement.
- Connexion avec adresse e-mail et mot de passe.
- Affichage d'un message de bienvenue avec le nom de l'utilisateur connecté.
- Déconnexion.

## 3. Technologies utilisées

- PHP 8.2
- Laravel 12
- MySQL
- HTML
- Blade
- Git et GitHub

## 4. Installation du projet

### Prérequis

Avant de commencer, installer :

- PHP 8.2 ou une version compatible.
- Composer.
- MySQL.
- Git.

### Étape 1 : récupérer le projet

```bash
git clone https://github.com/penielmermozadjanohoun-coder/projet-inscription-connexion.git
```

Entrer dans le dossier :

```bash
cd projet-inscription-connexion
```

### Étape 2 : installer les dépendances

```bash
composer install
```

### Étape 3 : configurer l'environnement

Créer le fichier `.env` à partir du modèle :

```powershell
Copy-Item .env.example .env
```

Générer la clé de l'application :

```bash
php artisan key:generate
```

### Étape 4 : configurer la base de données

Créer une base de données MySQL appelée `projet_inscription_connexion`.

Ouvrir le fichier `.env` et renseigner les paramètres de connexion à MySQL :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=git
DB_USERNAME=root
DB_PASSWORD=
```

Adapter le nom d'utilisateur et le mot de passe selon la configuration MySQL de l'ordinateur.

### Étape 5 : créer les tables

Exécuter les migrations :

```bash
php artisan migrate
```

### Étape 6 : démarrer le serveur

```bash
php artisan serve
```

Ouvrir ensuite cette adresse dans le navigateur :

http://127.0.0.1:8000

## 5. Utilisation de l'application

1. Accéder à la page d'inscription.
2. Remplir le formulaire avec le nom, l'adresse e-mail, le mot de passe et sa confirmation.
3. Valider l'inscription.
4. Se connecter avec l'adresse e-mail et le mot de passe enregistrés.
5. Accéder au tableau de bord et voir le message de bienvenue personnalisé.
6. Se déconnecter à l'aide du bouton prévu à cet effet.

## 6. Sécurité

Les mots de passe sont hachés avant leur enregistrement dans la base de données.

Le fichier `.env`, qui contient les paramètres personnels de configuration, n'est pas publié sur GitHub.

## 7. Auteur

Projet réalisé dans le cadre d'un travail pratique d'apprentissage du développement web avec Laravel.