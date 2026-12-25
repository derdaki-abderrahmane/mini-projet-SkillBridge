# SkillBridge

**Plateforme web d'échange gratuit de compétences entre étudiants.**

Mini-projet de développement Backend — École Supérieure de Technologie d'Oujda (ESTO), Université Mohammed Premier.
Encadré par **Dr. Mohammed Berrahal**.

> Exemple : un étudiant maîtrise PHP/Laravel et veut apprendre Photoshop ; un autre maîtrise Photoshop et veut apprendre PHP/Laravel.
> SkillBridge les met en relation pour échanger leurs compétences gratuitement.

Dépôt : https://github.com/derdaki-abderrahmane/mini-projet-SkillBridge

## Fonctionnalités

**Visiteur** : page d'accueil, inscription, connexion.

**Étudiant**
- Tableau de bord : statistiques, dernières notifications, suggestions d'étudiants
- Profil : photo, filière, niveau d'études, description
- Compétences proposées et recherchées (débutant, intermédiaire, avancé) : ajout, modification, suppression
- Recherche d'étudiants par nom, compétence ou domaine
- Demandes d'échange : envoyer, accepter, refuser (reçues, envoyées, acceptées)
- Messagerie privée, ouverte après acceptation d'un échange (accès réservé aux deux participants)
- Notifications : nouvelle demande, demande acceptée, demande refusée, nouveau message
- Paramètres : modification du mot de passe, suppression du compte

**Administrateur** : statistiques de la plateforme, gestion des utilisateurs (activation, rôle, suppression), du catalogue de compétences et des demandes d'échange.

## Technologies

Laravel 12 · PHP 8.2 · MySQL · Blade · Bootstrap 5 · Bootstrap Icons · HTML5 / CSS3 / JavaScript · Composer · XAMPP · Git

## Architecture (MVC)

| Dossier | Contenu |
|---|---|
| `database/migrations` | 8 migrations : extension de `users` et 7 tables (`profiles`, `skills`, `user_skills`, `exchange_requests`, `conversations`, `messages`, `notifications`) |
| `app/Models` | `User`, `Profile`, `Skill`, `UserSkill`, `ExchangeRequest`, `Conversation`, `Message`, `UserNotification` |
| `app/Http/Controllers` | Auth, Dashboard, Profile, Skill, Student, Exchange, Conversation, Notification, Settings + `Admin/` |
| `app/Http/Requests` | Validation (Form Requests) |
| `app/Http/Middleware` | `AdminMiddleware`, `EnsureUserIsActive` |
| `routes/web.php` | Toutes les routes |
| `resources/views` | Layouts, composants Blade, pages |
| `database/seeders` | Données de démonstration |

### Base de données

```
users 1──1 profiles
users 1──N user_skills N──1 skills        (type : offered / wanted, level)
users 1──N exchange_requests              (requester_id, receiver_id)
skills 1──N exchange_requests             (offered_skill_id, wanted_skill_id)
exchange_requests 1──1 conversations 1──N messages
users 1──N notifications
```

## Installation (Windows + XAMPP)

**Prérequis** : PHP 8.2, Composer, Git, XAMPP avec **MySQL démarré**.

```powershell
git clone https://github.com/derdaki-abderrahmane/mini-projet-SkillBridge.git
cd mini-projet-SkillBridge
composer install
copy .env.example .env
php artisan key:generate
```

Créez la base de données **`skillbridge`** (interclassement `utf8mb4_unicode_ci`) dans phpMyAdmin
(`http://localhost/phpmyadmin`), puis modifiez les lignes suivantes du fichier `.env` :

```env
APP_NAME=SkillBridge
APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=skillbridge
DB_USERNAME=root
DB_PASSWORD=
```

Puis créez les tables, les données de démonstration et lancez le serveur :

```powershell
php artisan migrate:fresh --seed --force
php artisan storage:link
php artisan serve
```

Ouvrez **http://localhost:8000**.

## Comptes de démonstration

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@skillbridge.test` | `Admin@12345` |
| Étudiant | `yassine@skillbridge.test` | `Password123` |
| Étudiant | `salma@skillbridge.test` | `Password123` |

Autres étudiants : `omar@`, `imane@`, `mehdi@`, `kenza@`, `anas@`, `hiba@` + `skillbridge.test` (même mot de passe).

**Scénario conseillé** : connectez-vous avec `yassine`, acceptez la demande de `mehdi` dans « Demandes reçues »,
puis discutez dans la messagerie. Connectez-vous ensuite avec `mehdi` (autre navigateur) pour voir la notification.

## Sécurité

Protection CSRF, mots de passe hashés (bcrypt), validation par Form Requests, requêtes préparées (Eloquent),
échappement Blade, contrôle des fichiers envoyés (image, 2 Mo max), limitation des tentatives de connexion,
middlewares d'accès (erreur 403 pour toute ressource non autorisée).

## Auteur

Projet réalisé par **DERDAKI Abderrahmane** et **BOUMEDIENE HAMZA** (compte GitHub : [derdaki-abderrahmane](https://github.com/derdaki-abderrahmane))
dans le cadre du module de développement Backend, ESTO Oujda.
