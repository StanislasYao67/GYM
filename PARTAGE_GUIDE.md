# 🔗 Guide de Partage et Installation

## 📤 Étape 1: Partager le Lien Google Drive

### Méthode 1: Partager avec une personne spécifique
1. **Sur Google Drive**
   - Faire clic droit sur `gym-project.zip`
   - Sélectionner **"Partager"**
   - Ajouter l'email du destinataire
   - Choisir les permissions :
     - **"Visualisateur"** : Peut seulement télécharger
     - **"Éditeur"** : Peut modifier/supprimer

### Méthode 2: Créer un lien public
1. **Sur Google Drive**
   - Faire clic droit sur `gym-project.zip`
   - Sélectionner **"Partager"**
   - Cliquer sur **"Modifier les restrictions"**
   - Choisir **"Tous les utilisateurs disposant du lien"**
   - Sélectionner **"Visualisateur"**
   - Copier le lien généré

### Exemple de message à envoyer
```
👋 Salut !

Voici le lien pour télécharger le projet Gym Management :

🔗 Lien Google Drive : [COLLER LE LIEN ICI]

📋 Instructions d'installation :
1. Télécharger le fichier gym-project.zip
2. Le décompresser dans C:\wamp64\www\gym\
3. Suivre le guide d'installation ci-dessous

📞 Si besoin d'aide : [VOTRE NUMÉRO/EMAIL]

Bonne installation ! 🚀
```

---

## 📥 Étape 2: Instructions pour le Destinataire

### Prérequis sur la nouvelle machine
```
✅ Logiciels nécessaires :
- PHP 8.2+ (vérifier avec php -v)
- Composer (vérifier avec composer -v)
- Node.js 18+ (vérifier avec node -v)
- MySQL/MariaDB installé
- WAMP/XAMP/MAMP (selon l'OS)
```

### Installation Complète

#### 1. Téléchargement et Préparation
```bash
# 1. Télécharger depuis le lien Google Drive
# 2. Décompresser gym-project.zip
# 3. Placer dans C:\wamp64\www\gym\
```

#### 2. Configuration Backend
```bash
# Ouvrir un terminal/CMD
cd C:\wamp64\www\gym\backend

# Installer les dépendances PHP
composer install

# Créer le fichier de configuration
copy .env.example .env

# Générer la clé de l'application
php artisan key:generate

# Configurer la base de données dans .env
# Ouvrir le fichier .env et modifier :
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gym
DB_USERNAME=root
DB_PASSWORD=

# Créer la base de données
# Via phpMyAdmin :
# 1. Ouvrir phpMyAdmin (http://localhost/phpmyadmin)
# 2. Cliquer sur "Nouvelle base de données"
# 3. Nommer "gym" et cliquer "Créer"

# Lancer les migrations (crée les tables)
php artisan migrate

# Peupler la base de données (utilisateurs de test)
php artisan db:seed
```

#### 3. Configuration Frontend
```bash
# Ouvrir un autre terminal/CMD
cd C:\wamp64\www\gym\frontend

# Installer les dépendances Node.js
npm install

# Vérifier la configuration de l'API
# Ouvrir frontend/src/stores/auth.js
# Vérifier que l'URL est correcte :
const API_BASE_URL = 'http://localhost:8000/api';
```

#### 4. Démarrer le Projet
```bash
# Terminal 1 - Démarrer le backend
cd C:\wamp64\www\gym\backend
php artisan serve --host=127.0.0.1 --port=8000

# Terminal 2 - Démarrer le frontend
cd C:\wamp64\www\gym\frontend
npm run dev
```

#### 5. Accéder à l'Application
```
Backend API : http://localhost:8000
Frontend    : http://localhost:5173 (ou URL affichée par npm run dev)
```

---

## 🔐 Accès par Défaut

### Compte Administrateur
```
📧 Email    : admin@gym.com
🔑 Password : admin123
```

### Utilisateurs de Test
```
📧 Email    : test@example.com
🔑 Password : password123
```

---

## 🚨 Dépannage Commun

### Problème 1: "composer not found"
```bash
# Solution : Installer Composer
# Télécharger depuis https://getcomposer.org/
# Ajouter au PATH Windows
```

### Problème 2: "php command not found"
```bash
# Solution : Ajouter PHP au PATH
# WAMP : C:\wamp64\bin\php\php8.2.x\
# XAMP : C:\xampp\php\
```

### Problème 3: "npm command not found"
```bash
# Solution : Réinstaller Node.js
# Télécharger depuis https://nodejs.org/
# Redémarrer l'ordinateur
```

### Problème 4: Erreur de connexion base de données
```bash
# Vérifier dans .env :
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gym
DB_USERNAME=root
DB_PASSWORD=

# S'assurer que MySQL/WAMP est démarré
```

### Problème 5: Erreur 404 sur frontend
```bash
# Vérifier que le backend tourne sur port 8000
# Vérifier que le frontend est bien démarré
# Rafraîchir la page du navigateur
```

---

## 📋 Checklist d'Installation

### ✅ Backend
- [ ] Composer installé
- [ ] `composer install` exécuté
- [ ] Fichier `.env` créé et configuré
- [ ] Base de données "gym" créée
- [ ] `php artisan migrate` exécuté
- [ ] `php artisan db:seed` exécuté
- [ ] `php artisan serve` démarré

### ✅ Frontend
- [ ] Node.js installé
- [ ] `npm install` exécuté
- [ ] Configuration API vérifiée
- [ ] `npm run dev` démarré

### ✅ Tests
- [ ] Backend accessible sur http://localhost:8000
- [ ] Frontend accessible sur http://localhost:5173
- [ ] Connexion admin possible
- [ ] Page dashboard accessible

---

## 📞 Support

### Si le destinataire a des problèmes
```
🔧 Points à vérifier :
1. Versions PHP/Node.js correctes
2. WAMP/XAMP bien démarré
3. Base de données créée
4. Ports 8000 et 5173 libres

📞 Contacter pour aide :
- Email : [VOTRE EMAIL]
- Téléphone : [VOTRE NUMÉRO]
```

---

## 🔄 Mise à Jour Future

### Pour envoyer des mises à jour
```
1. Modifier le code sur votre machine
2. Recréer le zip avec les nouvelles versions
3. Uploader sur Google Drive (remplacer l'ancien)
4. Envoyer le nouveau lien
5. Le destinataire refait l'installation
```

---

## 📊 Temps Estimé d'Installation

```
⏱️ Temps total : 15-30 minutes

- Téléchargement : 2-5 minutes
- Décompression : 1 minute
- Composer install : 3-5 minutes
- NPM install : 2-4 minutes
- Configuration BDD : 2-3 minutes
- Démarrage : 1 minute
- Tests : 5-10 minutes
```

---

*Votre projet est maintenant prêt à être partagé et installé facilement !* 🔗
