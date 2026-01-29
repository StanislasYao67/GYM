# 📚 Guide du Développeur

## 🚀 Démarrage Rapide

### Prérequis
- PHP 8.2+
- Composer
- Node.js 18+
- MySQL/MariaDB
- Git

### Installation Backend
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve --host=127.0.0.1 --port=8000
```

### Installation Frontend
```bash
cd frontend
npm install
npm run dev
```

---

## 📁 Structure des Fichiers Importants

### Backend Laravel
```
backend/
├── app/Http/Controllers/
│   ├── Auth/
│   │   ├── RegisteredUserController.php  # Inscription
│   │   └── AuthenticatedSessionController.php  # Connexion
│   ├── AdminController.php              # Administration
│   ├── UserController.php               # CRUD Users
│   ├── BookingController.php            # Réservations
│   └── EquipmentController.php         # Équipements
├── app/Models/
│   ├── User.php                         # Modèle utilisateur
│   ├── Booking.php                      # Modèle réservation
│   └── Equipment.php                    # Modèle équipement
├── database/migrations/                 # Structure BDD
├── routes/api.php                       # Routes API
└── .env                                # Configuration
```

### Frontend Vue.js
```
frontend/src/
├── stores/
│   ├── auth.js          # Gestion authentification
│   ├── admin.js         # Fonctions admin
│   ├── gym.js           # Données gym
│   └── notifications.js # Notifications
├── views/
│   ├── Dashboard.vue    # Tableau de bord
│   ├── Calendar.vue     # Réservations
│   ├── Profile.vue     # Profil utilisateur
│   └── Admin/
│       └── Dashboard.vue # Admin dashboard
├── router/              # Configuration routes
└── components/          # Composants réutilisables
```

---

## 🔧 Points d'Extension

### Ajouter un Nouveau Modèle

1. **Créer le modèle**
```bash
php artisan make:model ModelName -m
```

2. **Définir la migration**
```php
// database/migrations/xxxx_create_model_names_table.php
Schema::create('model_names', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->timestamps();
});
```

3. **Créer le controller**
```bash
php artisan make:controller ModelNameController --api
```

4. **Ajouter les routes**
```php
// routes/api.php
Route::apiResource('model-names', ModelNameController::class);
```

### Ajouter une Page Frontend

1. **Créer le composant**
```vue
<!-- src/views/NewPage.vue -->
<template>
  <div class="new-page">
    <h1>Nouvelle Page</h1>
  </div>
</template>
```

2. **Ajouter la route**
```javascript
// src/router/index.js
{
  path: '/new-page',
  name: 'new-page',
  component: () => import('../views/NewPage.vue'),
  meta: { requiresAuth: true }
}
```

---

## 🐛 Debugging & Dépannage

### Backend Debugging

1. **Logs Laravel**
```bash
php artisan log:clear
tail -f storage/logs/laravel.log
```

2. **Debug en temps réel**
```php
// Dans un controller
\Log::debug('Variable:', $variable);
dd($variable); // Die and Dump
```

3. **Tester les API**
```bash
# Utiliser les scripts de test
php test_admin.php
php test_booking.php
php test_users.php
```

### Frontend Debugging

1. **Console Vue DevTools**
```bash
npm install --save-dev @vue/devtools
```

2. **Debug des stores Pinia**
```javascript
// Dans un composant
import { useAuthStore } from '@/stores/auth';
const authStore = useAuthStore();
console.log('Store state:', authStore.$state);
```

3. **Network debugging**
```javascript
// Interceptor Axios pour debug
axios.interceptors.request.use(request => {
  console.log('Request:', request);
  return request;
});
```

---

## 🔐 Sécurité

### Backend Security

1. **Validation des inputs**
```php
// Toujours valider les données
$validated = $request->validate([
    'email' => 'required|email|max:255',
    'password' => 'required|min:8',
]);
```

2. **Protection contre les abus**
```php
// Rate limiting
Route::middleware('throttle:60,1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});
```

3. **Sanctum Tokens**
```php
// Révoquer les tokens compromis
$user->tokens()->delete();
```

### Frontend Security

1. **Protection XSS**
```vue
<!-- Toujours utiliser v-text ou interpolation -->
<div>{{ userContent }}</div> <!-- ✅ Sûr -->
<div v-html="userContent"></div> <!-- ❌ Dangereux -->
```

2. **Token storage**
```javascript
// Utiliser httpOnly cookies en production
// localStorage pour le développement
localStorage.setItem('token', token);
```

---

## 📊 Performance

### Backend Optimization

1. **Eager Loading**
```php
// Éviter N+1 queries
$bookings = Booking::with('user', 'equipment')->get();
```

2. **Caching**
```php
// Mettre en cache les données fréquentes
$users = Cache::remember('users', 3600, function () {
    return User::all();
});
```

3. **Database Indexing**
```php
// Ajouter des indexes dans les migrations
$table->index('user_id');
$table->index(['status', 'created_at']);
```

### Frontend Optimization

1. **Lazy Loading**
```javascript
// Charger les composants à la demande
const AdminDashboard = () => import('../views/Admin/Dashboard.vue');
```

2. **State Management**
```javascript
// Éviter les re-renders inutiles
const computedUsers = computed(() => {
  return users.value.filter(user => user.status === 'active');
});
```

---

## 🧪 Tests

### Backend Tests

1. **Créer un test**
```bash
php artisan make:test BookingTest
```

2. **Exemple de test**
```php
public function test_can_create_booking()
{
    $user = User::factory()->create();
    $response = $this->actingAs($user)
                     ->post('/api/bookings', [
                         'user_id' => $user->id,
                         'start_time' => now()->addHour(),
                         'end_time' => now()->addHours(2),
                     ]);
    
    $response->assertStatus(201);
}
```

3. **Lancer les tests**
```bash
php artisan test
php artisan test --filter BookingTest
```

### Frontend Tests

1. **Tests unitaires avec Vitest**
```bash
npm install --save-dev vitest @vue/test-utils
```

2. **Exemple de test**
```javascript
import { describe, it, expect } from 'vitest';
import { mount } from '@vue/test-utils';
import Dashboard from '../views/Dashboard.vue';

describe('Dashboard', () => {
  it('renders user welcome message', () => {
    const wrapper = mount(Dashboard);
    expect(wrapper.text()).toContain('Bienvenue');
  });
});
```

---

## 🚀 Déploiement

### Configuration Production

1. **Backend**
```bash
# Optimiser l'application
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

2. **Frontend**
```bash
# Build pour production
npm run build
# Les fichiers sont dans dist/
```

3. **Environment Variables**
```env
# .env.production
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=gym_production
DB_USERNAME=your-username
DB_PASSWORD=your-password
```

---

## 📝 Bonnes Pratiques

### Code Style

1. **PHP (PSR-12)**
```php
// Noms de classes en PascalCase
class BookingController
{
    // Noms de méthodes en camelCase
    public function createBooking()
    {
        // Variables en snake_case
        $booking_data = [];
    }
}
```

2. **JavaScript (ESLint)**
```javascript
// Constants en UPPER_SNAKE_CASE
const API_BASE_URL = 'http://localhost:8000/api';

// Fonctions en camelCase
const fetchUsers = async () => {
  // Variables en camelCase
  const userData = [];
};
```

### Git Workflow

1. **Branches**
```bash
main          # Production
develop       # Développement
feature/xxx   # Nouvelle fonctionnalité
bugfix/xxx    # Correction de bug
hotfix/xxx    # Correction urgente
```

2. **Commits**
```bash
feat: add user registration
fix: resolve booking validation error
docs: update API documentation
refactor: optimize database queries
```

---

## 🔍 Monitoring

### Logs et Métriques

1. **Application Logs**
```php
// Logs structurés
Log::info('User registered', [
    'user_id' => $user->id,
    'email' => $user->email,
    'ip' => request()->ip()
]);
```

2. **Performance Monitoring**
```php
// Mesurer le temps d'exécution
$start = microtime(true);
// ... code à mesurer
$duration = microtime(true) - $start;
Log::debug('Query duration', ['seconds' => $duration]);
```

---

## 📚 Ressources Utiles

### Documentation
- [Laravel Documentation](https://laravel.com/docs)
- [Vue.js Documentation](https://vuejs.org/guide)
- [Pinia Documentation](https://pinia.vuejs.org)
- [Vite Documentation](https://vitejs.dev)

### Outils
- [Laravel Telescope](https://laravel.com/docs/telescope) - Debugging
- [Laravel Horizon](https://laravel.com/docs/horizon) - Queue monitoring
- [Vue DevTools](https://devtools.vuejs.org) - Frontend debugging

---

*Ce guide est évolutif et sera mis à jour régulièrement* 📚
