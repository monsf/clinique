# Guide de déploiement sur InfinityFree

## ✅ Projet configuré pour la production

Le projet est maintenant **entièrement configuré** pour InfinityFree. Tous les liens pointent correctement vers la racine du site. Vous pouvez **copier-coller directement** les fichiers en production.

## 📋 Modifications apportées

Tous les liens et chemins du projet ont été adaptés pour fonctionner aussi bien en local qu'en production sur InfinityFree.

### Configuration automatique

Le projet détecte automatiquement s'il est en **local** (localhost) ou en **production** et adapte les chemins :

- **Local** : BASE_PATH = `/PHP/SAE_S3/clinique_vet_sae_s3/`
- **Production InfinityFree** : BASE_PATH = `/` (racine)

### Fichiers configurés

1. **config.php** ✅
   - Configuration centralisée des chemins
   - Détection automatique de l'environnement (local vs production)
   - BASE_PATH configuré à `/` pour la production

2. **.htaccess** ✅
   - RewriteBase à la racine `/`
   - Redirection vers `index.php`
   - Sécurité et optimisation des performances

3. **index.php** ✅
   - Liens corrigés avec les constantes
   - Compatible production

4. **Back-End/Back-Choix-Vet.php** ✅
   - Utilise COMMUN_URL au lieu de chemins relatifs

5. **Tous les fichiers PHP** ✅
   - Utilisation systématique des constantes de config.php
   - Chemins absolus via les constantes

## 🚀 Instructions de déploiement sur InfinityFree

### Étape 1 : Préparer les fichiers

✅ **Tous les fichiers sont déjà prêts !** Aucune modification manuelle nécessaire.

### Étape 2 : Créer un compte InfinityFree

1. Allez sur https://infinityfree.net
2. Créez un compte gratuit
3. Créez un nouveau site web
4. Notez votre :
   - Nom de domaine (ex: votresite.infinityfreeapp.com)
   - Accès FTP (hôte, utilisateur, mot de passe)
   - Accès base de données MySQL

### Étape 3 : Configurer la base de données

#### Option A : Utiliser une BDD MySQL sur InfinityFree

1. Créez une base de données MySQL depuis le panneau de contrôle
2. Notez les informations de connexion
3. Modifiez [Back-End/pdo.php](Back-End/pdo.php) section production (lignes 45-55) :
   ```php
   // CONFIGURATION POUR HÉBERGEMENT (InfinityFree, etc.)
   $dsn = 'mysql:host=sqlXXX.infinityfree.com;dbname=votre_bdd;charset=utf8mb4';
   $user = 'votre_utilisateur';
   $password = 'votre_mot_de_passe';
   $options = [
       PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
       PDO::ATTR_TIMEOUT => 10,
   ];
   ```
4. Importez votre structure de base de données via phpMyAdmin

#### Option B : Continuer avec la BDD distante Aiven

- Vérifiez que InfinityFree autorise les connexions sortantes vers votre serveur Aiven
- Gardez la configuration actuelle (déjà en place)

### Étape 4 : Uploader les fichiers

1. Connectez-vous via FTP (FileZilla recommandé)
   - Hôte : ftpupload.net (ou celui fourni)
   - Utilisateur : votre_username
   - Mot de passe : votre_password
   
2. Uploadez **tous** les fichiers dans le dossier `htdocs/` :
   ```
   htdocs/
   ├── .htaccess
   ├── config.php
   ├── header.php
   ├── footer.php
   ├── admin/
   ├── Back-End/
   ├── client/
   ├── commun/
   ├── veterinaire/
   ├── imageSite/
   ├── uploads/
   ├── certificat/
   └── vendor/
   ```

### Étape 5 : Vérifier les permissions

1. Assurez-vous que le dossier `uploads/` est accessible en écriture (chmod 755 ou 775)
2. Vérifiez que le dossier `uploads/produits/` existe

### Étape 6 : Tester le site

1. Accédez à votre site : `http://votresite.infinityfreeapp.com`
2. Vous devriez être redirigé vers `/commun/index.php`
3. Testez :
   - Connexion/inscription
   - Navigation entre les pages
   - Upload d'images (si applicable)
   - Création de rendez-vous

## 🔧 Configuration avancée

### Activer HTTPS (SSL)

1. Attendez 24-72h après création du compte (certificat auto-généré)
2. Décommentez dans [.htaccess](.htaccess) lignes 13-15 :
   ```apache
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

### Modifier la page d'accueil par défaut

Dans [.htaccess](.htaccess) ligne 18 :
```apache
RewriteRule ^$ /commun/index.php [L]
```

### Masquer les erreurs PHP en production

Déjà configuré dans [.htaccess](.htaccess) et [Back-End/pdo.php](Back-End/pdo.php)

## 📝 Structure des constantes disponibles

Utilisez ces constantes dans vos fichiers PHP :

```php
// Chemins de base
BASE_PATH      // Ex: '/' ou '/sous-dossier/'
BASE_URL       // Ex: 'https://votresite.com/'
ROOT_DIR       // Chemin absolu vers la racine

// URLs pour les liens (href, src, action)
ADMIN_URL           // 'admin/'
CLIENT_URL          // 'client/'
COMMUN_URL          // 'commun/'
VETERINAIRE_URL     // 'veterinaire/'
BACK_END_URL        // 'Back-End/'
IMAGES_URL          // 'imageSite/'
UPLOADS_URL         // 'uploads/'

// URLs CSS
CSS_ADMIN_URL       // 'admin/cssAdmin/'
CSS_CLIENT_URL      // 'client/cssClient/'
CSS_COMMUN_URL      // 'commun/cssCommun/'
CSS_VETERINAIRE_URL // 'veterinaire/cssVeterinaire/'

// Chemins absolus pour include/require
ADMIN_DIR
CLIENT_DIR
COMMUN_DIR
VETERINAIRE_DIR
BACK_END_DIR
```

## ❓ Problèmes courants

### Erreur "Page not found"
- Vérifiez [config.php](config.php) → BASE_PATH correspond à votre structure
- Vérifiez que .htaccess a été uploadé

### Images ne s'affichent pas
- Vérifiez les permissions du dossier imageSite/ (755)
- Vérifiez dans le code source HTML que les chemins sont corrects

### Erreur de connexion à la base de données
- Vérifiez [Back-End/pdo.php](Back-End/pdo.php) (les identifiants de production)
- Sur InfinityFree, utilisez `localhost` comme hôte MySQL

### CSS ne charge pas
- Videz le cache du navigateur (Ctrl+Shift+R)
- Vérifiez que les fichiers CSS ont été uploadés

## 📞 Support

- Documentation InfinityFree : https://forum.infinityfree.net/
- Logs d'erreurs : Consultez `error_log.txt` à la racine de votre site

## ✅ Checklist finale

- [ ] config.php configuré avec le bon BASE_PATH
- [ ] pdo.php configuré avec les bons identifiants BDD
- [ ] Tous les fichiers uploadés dans htdocs/
- [ ] Permissions uploads/ en 755
- [ ] Base de données créée et importée
- [ ] Test de navigation sur le site
- [ ] Test de connexion/inscription
- [ ] Test des fonctionnalités principales

Bon déploiement ! 🎉
