<?php
/**
 * Configuration des chemins pour l'application
 * Adaptable pour différents environnements (localhost, InfinityFree, etc.)
 */

// Détecter l'environnement
define('IS_LOCAL', $_SERVER['HTTP_HOST'] === 'localhost' || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false);

// Définir le chemin de base selon l'environnement
if (IS_LOCAL) {
    // Configuration pour localhost (WAMP/XAMPP) - DÉTECTION AUTOMATIQUE
    // Calcule le chemin relatif depuis DOCUMENT_ROOT
    $scriptDir = str_replace('\\', '/', __DIR__);
    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $relativePath = str_replace($docRoot, '', $scriptDir);
    define('BASE_PATH', $relativePath . '/');
} else {
    // Configuration pour InfinityFree (ou autre hébergement)
    // Le site sera à la racine du domaine (htdocs/)
    define('BASE_PATH', '/');
}

// URL complète du site
define('BASE_URL', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . BASE_PATH);

// Chemins absolus vers les dossiers principaux
define('ROOT_DIR', $_SERVER['DOCUMENT_ROOT'] . BASE_PATH);
define('BACK_END_DIR', ROOT_DIR . 'Back-End/');
define('ADMIN_DIR', ROOT_DIR . 'admin/');
define('CLIENT_DIR', ROOT_DIR . 'client/');
define('COMMUN_DIR', ROOT_DIR . 'commun/');
define('VETERINAIRE_DIR', ROOT_DIR . 'veterinaire/');
define('UPLOADS_DIR', ROOT_DIR . 'uploads/');
define('IMAGES_DIR', ROOT_DIR . 'imageSite/');
define('CERTIFICAT_DIR', ROOT_DIR . 'certificat/');

// Chemins relatifs pour les URLs (href, src, action)
define('BACK_END_URL', BASE_PATH . 'Back-End/');
define('ADMIN_URL', BASE_PATH . 'admin/');
define('CLIENT_URL', BASE_PATH . 'client/');
define('COMMUN_URL', BASE_PATH . 'commun/');
define('VETERINAIRE_URL', BASE_PATH . 'veterinaire/');
define('UPLOADS_URL', BASE_PATH . 'uploads/');
define('IMAGES_URL', BASE_PATH . 'imageSite/');

// Chemins vers les fichiers CSS
define('CSS_ADMIN_URL', ADMIN_URL . 'cssAdmin/');
define('CSS_CLIENT_URL', CLIENT_URL . 'cssClient/');
define('CSS_COMMUN_URL', COMMUN_URL . 'cssCommun/');
define('CSS_VETERINAIRE_URL', VETERINAIRE_URL . 'cssVeterinaire/');

/**
 * Fonction helper pour obtenir un chemin relatif depuis n'importe quel dossier
 * @param string $from Dossier actuel (admin, client, commun, veterinaire, back-end)
 * @param string $to Dossier cible
 * @return string Chemin relatif
 */
function getRelativePath($from, $to) {
    $from = strtolower($from);
    $to = strtolower($to);
    
    // Si on est déjà dans le bon dossier
    if ($from === $to) {
        return '';
    }
    
    // Mapping des chemins relatifs
    $paths = [
        'admin' => [
            'back-end' => '../Back-End/',
            'client' => '../client/',
            'commun' => '../commun/',
            'veterinaire' => '../veterinaire/',
            'root' => '../',
            'images' => '../imageSite/'
        ],
        'client' => [
            'back-end' => '../Back-End/',
            'admin' => '../admin/',
            'commun' => '../commun/',
            'veterinaire' => '../veterinaire/',
            'root' => '../',
            'images' => '../imageSite/'
        ],
        'commun' => [
            'back-end' => '../Back-End/',
            'admin' => '../admin/',
            'client' => '../client/',
            'veterinaire' => '../veterinaire/',
            'root' => '../',
            'images' => '../imageSite/'
        ],
        'veterinaire' => [
            'back-end' => '../Back-End/',
            'admin' => '../admin/',
            'client' => '../client/',
            'commun' => '../commun/',
            'root' => '../',
            'images' => '../imageSite/'
        ],
        'back-end' => [
            'admin' => '../admin/',
            'client' => '../client/',
            'commun' => '../commun/',
            'veterinaire' => '../veterinaire/',
            'root' => '../',
            'images' => '../imageSite/',
            'certificat' => '../certificat/'
        ]
    ];
    
    return $paths[$from][$to] ?? '';
}

/**
 * Fonction pour obtenir le chemin absolu vers un fichier Back-End
 * @param string $filename Nom du fichier
 * @return string Chemin complet
 */
function getBackEndPath($filename) {
    return BACK_END_DIR . $filename;
}

/**
 * Fonction pour vérifier si on est en environnement de production
 * @return bool
 */
function isProduction() {
    return !IS_LOCAL;
}
?>
