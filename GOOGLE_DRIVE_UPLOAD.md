# 📤 Guide Upload Google Drive

## 🎯 Méthode 1: Via Interface Web (Recommandé)

### Étape 1: Préparer le projet
```bash
# 1. Créer un dossier de transfert propre
mkdir C:\gym-transfer
cd C:\gym-transfer

# 2. Copier uniquement les dossiers nécessaires
xcopy C:\wamp64\www\gym\backend C:\gym-transfer\backend /E /I
xcopy C:\wamp64\www\gym\frontend C:\gym-transfer\frontend /E /I
xcopy C:\wamp64\www\gym\database C:\gym-transfer\database /E /I
xcopy C:\wamp64\www\gym\public C:\gym-transfer\public /E /I
xcopy C:\wamp64\www\gym\bootstrap C:\gmm-transfer\bootstrap /E /I
xcopy C:\wamp64\www\gym\config C:\gym-transfer\config /E /I
xcopy C:\wamp64\www\gym\routes C:\gym-transfer\routes /E /I

# 3. Copier les fichiers importants
copy C:\wamp64\www\gym\composer.json C:\gym-transfer\
copy C:\wamp64\www\gym\composer.lock C:\gym-transfer\
copy C:\wamp64\www\gym\package.json C:\gym-transfer\
copy C:\wamp64\www\gym\package-lock.json C:\gym-transfer\
copy C:\wamp64\www\gym\vite.config.js C:\gym-transfer\
copy C:\wamp64\www\gym\artisan C:\gym-transfer\
copy C:\wamp64\www\gym\.env.example C:\gym-transfer\
copy C:\wamp64\www\gym\README.md C:\gym-transfer\
```

### Étape 2: Compresser le projet
```bash
# Option 1: Via l'explorateur Windows
1. Faire clic droit sur le dossier C:\gym-transfer
2. Sélectionner "Envoyer vers" → "Dossier compressé"
3. Renommer en "gym-project.zip"

# Option 2: Via PowerShell (plus contrôlé)
cd C:\
Compress-Archive -Path C:\gym-transfer\* -DestinationPath C:\gym-project.zip -Force
```

### Étape 3: Upload sur Google Drive
1. **Ouvrir Google Drive**
   - Aller sur https://drive.google.com
   - Se connecter avec votre compte Google

2. **Uploader le fichier**
   - Cliquer sur "+ Nouveau" en haut à gauche
   - Sélectionner "Téléchargement de fichiers"
   - Choisir `C:\gym-project.zip`
   - Attendre la fin du téléchargement

3. **Organiser**
   - Créer un dossier "Projets" si nécessaire
   - Déplacer le zip dans ce dossier
   - Renommer si besoin

---

## 🖥️ Méthode 2: Via Google Drive Desktop (Plus rapide)

### Installation Google Drive Desktop
1. Télécharger: https://www.google.com/drive/download/
2. Installer l'application
3. Se connecter avec votre compte Google
4. Choisir les dossiers à synchroniser

### Upload via synchronisation
```bash
# 1. Créer le dossier dans Google Drive
mkdir "C:\Users\VOTRE_NOM\Google Drive\Projets\gym-project"

# 2. Copier les fichiers
xcopy C:\wamp64\www\gym\backend "C:\Users\VOTRE_NOM\Google Drive\Projets\gym-project\backend" /E /I
xcopy C:\wamp64\www\gym\frontend "C:\Users\VOTRE_NOM\Google Drive\Projets\gym-project\frontend" /E /I
# ... continuer pour tous les dossiers

# 3. Attendre la synchronisation automatique
```

---

## 📋 Script PowerShell Automatisé

Créez ce fichier `upload_to_drive.ps1` :

```powershell
# Script d'upload automatique sur Google Drive
Write-Host "🚀 Préparation du projet pour Google Drive..." -ForegroundColor Green

# Variables
$sourcePath = "C:\wamp64\www\gym"
$transferPath = "C:\gym-transfer"
$zipPath = "C:\gym-project.zip"

# 1. Nettoyer et créer le dossier de transfert
if (Test-Path $transferPath) {
    Remove-Item $transferPath -Recurse -Force
}
New-Item -ItemType Directory -Path $transferPath | Out-Null

Write-Host "📁 Copie des dossiers essentiels..." -ForegroundColor Yellow

# 2. Copier les dossiers (sans vendor/node_modules)
$dossiers = @(
    "backend", "frontend", "database", "public", 
    "bootstrap", "config", "routes", "tests"
)

foreach ($dossier in $dossiers) {
    $source = Join-Path $sourcePath $dossier
    $dest = Join-Path $transferPath $dossier
    if (Test-Path $source) {
        Copy-Item -Path $source -Destination $dest -Recurse -Force
        Write-Host "✅ $dossier copié" -ForegroundColor Green
    }
}

# 3. Copier les fichiers importants
$fichiers = @(
    "composer.json", "composer.lock", "package.json", 
    "package-lock.json", "vite.config.js", "artisan", 
    ".env.example", "README.md", "ARCHITECTURE.md"
)

foreach ($fichier in $fichiers) {
    $source = Join-Path $sourcePath $fichier
    $dest = Join-Path $transferPath $fichier
    if (Test-Path $source) {
        Copy-Item -Path $source -Destination $dest -Force
        Write-Host "✅ $fichier copié" -ForegroundColor Green
    }
}

# 4. Supprimer les dossiers à exclure
$exclusions = @(
    "backend\vendor", "frontend\node_modules", 
    "backend\storage\logs", "backend\.env"
)

foreach ($exclusion in $exclusions) {
    $path = Join-Path $transferPath $exclusion
    if (Test-Path $path) {
        Remove-Item $path -Recurse -Force
        Write-Host "🗑️ $exclusion supprimé" -ForegroundColor Yellow
    }
}

# 5. Compresser
Write-Host "📦 Compression du projet..." -ForegroundColor Yellow
if (Test-Path $zipPath) {
    Remove-Item $zipPath -Force
}
Compress-Archive -Path "$transferPath\*" -DestinationPath $zipPath -Force

# 6. Informations
$zipSize = [math]::Round((Get-Item $zipPath).Length / 1MB, 2)
Write-Host "✨ Terminé !" -ForegroundColor Green
Write-Host "📂 Fichier créé: $zipPath" -ForegroundColor Cyan
Write-Host "📊 Taille: $zipSize MB" -ForegroundColor Cyan
Write-Host "🌤️  Uploadez ce fichier sur Google Drive" -ForegroundColor White

# 7. Ouvrir Google Drive (optionnel)
Start-Process "https://drive.google.com"
```

### Utilisation du script
```powershell
# 1. Ouvrir PowerShell en tant qu'administrateur
# 2. Naviguer vers le dossier
cd C:\wamp64\www\gym

# 3. Exécuter le script
.\upload_to_drive.ps1
```

---

## 📱 Méthode 3: Via Application Mobile

### Depuis smartphone/tablette
1. **Installer Google Drive**
   - App Store ou Google Play Store
   - Installer l'application Google Drive

2. **Transférer depuis PC**
   - Connecter le téléphone au PC via USB
   - Copier le fichier `gym-project.zip` sur le téléphone
   - Ouvrir Google Drive sur le téléphone
   - Cliquer sur "+" → "Télécharger"
   - Sélectionner le fichier zip

---

## 🔍 Vérification après Upload

### Sur Google Drive
1. **Vérifier le fichier**
   - Le fichier `gym-project.zip` doit apparaître
   - Taille: environ 70-150 MB
   - Statut: "Terminé"

2. **Tester le téléchargement**
   - Cliquer sur les 3 points à côté du fichier
   - Sélectionner "Télécharger"
   - Vérifier que le fichier se télécharge correctement

### Partage (optionnel)
```
Pour partager avec quelqu'un:
1. Faire clic droit sur le fichier
2. "Partager"
3. Ajouter l'email du destinataire
4. Choisir les permissions (visualisation/édition)
```

---

## 🚨 Conseils Importants

### ⚠️ Points d'attention
- **Vérifier la taille**: Google Drive gratuit = 15 GB
- **Connexion stable**: Upload peut prendre du temps
- **Double-check**: Ne pas inclure `.env` ou `vendor`

### ✅ Bonnes pratiques
- **Compresser**: Réduit la taille et simplifie le transfert
- **Nommer clairement**: `gym-project-v1.0.zip`
- **Documenter**: Inclure un README avec instructions

### 🔄 Sauvegarde
- **Garder une copie locale**: Ne supprimez pas l'original
- **Versionner**: `gym-project-v1.0.zip`, `gym-project-v1.1.zip`
- **Tester**: Essayez de télécharger pour vérifier

---

## 📞 Support si problème

### Erreurs communes
- **Fichier trop gros**: Diviser en plusieurs zips
- **Upload interrompu**: Réessayer avec connexion plus stable
- **Fichier corrompu**: Recompresser et réuploader

### Solutions alternatives
- **Dropbox**: Même procédure
- **OneDrive**: Intégré à Windows
- **WeTransfer**: Pour fichiers jusqu'à 2GB gratuit

---

*Votre projet est maintenant prêt à être partagé et déployé sur n'importe quelle machine !* 📤
