# 🏋️ Architecture du Projet Gym Management

## 📋 Vue d'ensemble

Projet de gestion de salle de sport avec architecture **Laravel + Vue.js** séparée en backend API et frontend SPA.

---

## 🏗️ Structure Globale

```
gym/
├── backend/                    # API Laravel
├── frontend/                   # Application Vue.js
├── database/                   # Migrations & Seeders
├── public/                     # Point d'entrée web
├── storage/                    # Fichiers & logs
├── bootstrap/                  # Configuration Laravel
├── config/                     # Configuration application
├── routes/                     # Routes API/Web
└── tests/                      # Tests unitaires
```

---

## 🔧 Backend (Laravel 11)

### Structure Backend
```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Contrôleurs API
│   │   │   ├── Auth/          # Authentification
│   │   │   ├── AdminController.php
│   │   │   ├── UserController.php
│   │   │   ├── BookingController.php
│   │   │   ├── EquipmentController.php
│   │   │   ├── GymClassController.php
│   │   │   └── TrainerController.php
│   │   └── Middleware/         # Middleware personnalisés
│   ├── Models/                # Modèles Eloquent
│   │   ├── User.php
│   │   ├── Booking.php
│   │   ├── Equipment.php
│   │   ├── GymClass.php
│   │   ├── Trainer.php
│   │   └── Membership.php
│   └── Providers/             # Service Providers
├── database/
│   ├── migrations/            # Structure BDD
│   ├── factories/            # Données de test
│   └── seeders/              # Peuplement BDD
├── routes/
│   ├── api.php               # Routes API
│   └── web.php               # Routes web
└── composer.json             # Dépendances PHP
```

### 🔐 Système d'Authentification

**Laravel Sanctum** pour l'authentification API token-based :

```php
// Routes publiques
POST /api/login          # Connexion
POST /api/logout         # Déconnexion
POST /api/register       # Inscription

// Routes protégées
GET  /api/me            # Infos utilisateur connecté
```

### 👥 Gestion des Rôles

**3 rôles utilisateurs** :
- `admin` : Administration complète
- `user` : Membre standard
- `coach` : Entraîneur personnel

**Statuts utilisateur** :
- `pending` : En attente de validation admin
- `active` : Compte validé
- `banned` : Compte banni

### 📊 Modèles de Données

#### User (Utilisateurs)
```php
- id, name, email, password
- role (user|admin|coach)
- status (pending|active|banned)
- membership_type (Standard|Premium|VIP)
- phone, email_verified_at
- ban_reason, banned_at
- created_at, updated_at
```

#### Booking (Réservations)
```php
- id, user_id, bookable_id, bookable_type
- start_time, end_time, status
- notes
- created_at, updated_at
```

#### Equipment (Équipements)
```php
- id, name, type, quantity
- status (available|maintenance|out_of_order)
- last_maintenance
- created_at, updated_at
```

#### GymClass (Cours Collectifs)
```php
- id, name, description, instructor_id
- max_participants, duration
- schedule, price
- created_at, updated_at
```

---

## 🎨 Frontend (Vue 3 + Vite)

### Structure Frontend
```
frontend/
├── src/
│   ├── components/           # Composants réutilisables
│   │   ├── common/         # Composants génériques
│   │   ├── forms/          # Formulaires
│   │   └── ui/             # Éléments UI
│   ├── views/              # Pages principales
│   │   ├── Dashboard.vue
│   │   ├── Calendar.vue
│   │   ├── Profile.vue
│   │   ├── Admin/
│   │   │   └── Dashboard.vue
│   │   └── Auth/
│   ├── stores/             # Pinia State Management
│   │   ├── auth.js         # Authentification
│   │   ├── admin.js        # Administration
│   │   ├── gym.js          # Données gym
│   │   └── notifications.js # Notifications
│   ├── router/             # Vue Router
│   ├── assets/             # Images, CSS
│   ├── App.vue             # Composant racine
│   └── main.js             # Point d'entrée
├── public/                 # Fichiers statiques
├── package.json            # Dépendances Node.js
└── vite.config.js          # Configuration Vite
```

### 🗂️ Architecture des Stores (Pinia)

#### auth.js - Gestion Authentification
```javascript
// État
user, token, isAuthenticated, loading, error

// Actions
login(), logout(), register()
fetchUser(), updateUser()
checkAuthStatus()
```

#### admin.js - Administration
```javascript
// État
users, stats, loading, error

// Actions
fetchUsers(), fetchStats()
validateUser(), banUser()
unbanUser()
```

#### gym.js - Données Gym
```javascript
// État
bookings, equipment, trainers, gymClasses
memberships, loading, error

// Actions
fetchBookings(), createBooking()
fetchEquipment(), createEquipment()
fetchTrainers(), fetchGymClasses()
```

#### notifications.js - Système de Notifications
```javascript
// État
notifications, unreadCount

// Actions
addNotification(), markAsRead()
clearNotifications()
```

### 🛣️ Structure des Routes (Vue Router)

```javascript
// Routes publiques
/login          # Connexion
/register       # Inscription

// Routes authentifiées
/dashboard      # Tableau de bord
/calendar       # Réservations
/profile        # Profil utilisateur
/equipment      # Équipements
/classes        # Cours collectifs
/trainers       # Entraîneurs

// Routes admin (protégées)
/admin          # Dashboard admin
/admin/users    # Gestion utilisateurs
/admin/stats    # Statistiques
/admin/settings # Configuration
```

---

## 🔌 API REST

### Endpoints Utilisateurs
```http
GET    /api/users              # Liste utilisateurs (admin)
GET    /api/users/{id}         # Détails utilisateur
PUT    /api/users/{id}         # Mise à jour utilisateur
DELETE /api/users/{id}         # Suppression utilisateur
```

### Endpoints Réservations
```http
GET    /api/bookings           # Liste réservations
POST   /api/bookings           # Créer réservation
GET    /api/bookings/{id}      # Détails réservation
PUT    /api/bookings/{id}      # Modifier réservation
DELETE /api/bookings/{id}      # Annuler réservation
```

### Endpoints Équipements
```http
GET    /api/equipment          # Liste équipements
POST   /api/equipment          # Ajouter équipement
GET    /api/equipment/{id}     # Détails équipement
PUT    /api/equipment/{id}     # Modifier équipement
DELETE /api/equipment/{id}     # Supprimer équipement
```

### Endpoints Admin
```http
GET    /api/admin/users        # Utilisateurs (admin)
GET    /api/admin/stats        # Statistiques (admin)
POST   /api/admin/users/{id}/validate  # Valider utilisateur
POST   /api/admin/users/{id}/ban       # Bannir utilisateur
```

---

## 🗄️ Base de Données

### Schéma Relationnel
```
Users (1) -----> (N) Bookings
Users (1) -----> (N) Memberships

Bookings (N) <-----> (1) Equipment
Bookings (N) <-----> (1) GymClasses  
Bookings (N) <-----> (1) Trainers

Users (1) -----> (N) GymClasses (instructor)
```

### Tables Principales
- **users** : Utilisateurs et authentification
- **bookings** : Réservations et planning
- **equipment** : Matériel de sport
- **gym_classes** : Cours collectifs
- **trainers** : Entraîneurs personnels
- **memberships** : Abonnements utilisateurs

---

## 🔐 Sécurité

### Backend Laravel
- **Laravel Sanctum** : Tokens API sécurisés
- **Middleware** : Vérification rôles et permissions
- **Validation** : Input validation et sanitization
- **CORS** : Configuration cross-origin
- **Rate Limiting** : Protection contre abus

### Frontend Vue
- **Token Storage** : localStorage sécurisé
- **Route Guards** : Protection des routes
- **XSS Protection** : Échappement automatique
- **CSRF Protection** : Tokens anti-CSRF

---

## 🚀 Déploiement

### Backend (Laravel)
```bash
# Installation
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed

# Démarrage
php artisan serve --host=127.0.0.1 --port=8000
```

### Frontend (Vue)
```bash
# Installation
npm install

# Développement
npm run dev

# Production
npm run build
```

### Configuration Production
- **Backend** : Serveur web (Apache/Nginx)
- **Frontend** : Fichiers statiques
- **Base de données** : MySQL/PostgreSQL
- **Cache** : Redis/Redis

---

## 📱 Fonctionnalités Clés

### 👤 Utilisateur Standard
- Inscription avec validation admin
- Connexion sécurisée
- Réservation d'équipements/cours
- Gestion profil personnel
- Historique réservations

### 👨‍💼 Administrateur
- Tableau de bord avec statistiques
- Validation des nouveaux utilisateurs
- Gestion des réservations
- Configuration équipements
- Rapports et analytics

### 🏋️ Fonctionnalités Gym
- Planning réservations
- Gestion équipements
- Cours collectifs
- Entraîneurs personnels
- Notifications automatiques

---

## 🔧 Technologies Utilisées

### Backend
- **Laravel 11** : Framework PHP
- **MySQL** : Base de données
- **Laravel Sanctum** : Authentification API
- **Eloquent ORM** : Mapping objet-relationnel

### Frontend
- **Vue 3** : Framework JavaScript
- **Pinia** : State management
- **Vue Router** : Routing client-side
- **Vite** : Build tool & dev server
- **Axios** : Client HTTP

### Développement
- **Composer** : Gestion dépendances PHP
- **npm** : Gestion dépendances JS
- **Git** : Version control

---

## 📊 Flux de Données

### Inscription Utilisateur
```
Frontend (Register) → API (/api/register) 
→ Controller → User Model → Database
→ Email Admin → Validation → Status Update
```

### Réservation
```
Frontend (Calendar) → API (/api/bookings)
→ BookingController → Booking Model 
→ Database → Calendar Update
```

### Validation Admin
```
Frontend (Admin) → API (/api/admin/users/{id}/validate)
→ AdminController → User Model
→ Database → Email User → Status Active
```

---

## 🔄 Mise à Jour & Maintenance

### Backend
- Migrations pour modifications BDD
- Seeders pour données de test
- Logs pour debugging
- Cache optimization

### Frontend
- Components modulaires
- Stores centralisés
- Lazy loading routes
- Error boundaries

---

*Architecture conçue pour être évolutive, maintenable et sécurisée* 🏋️‍♂️
