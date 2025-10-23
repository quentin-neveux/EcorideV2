<?php
// ==========================================
// EcoRide — point d’entrée principal (MVC)
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion du cœur du routeur
require_once dirname(__DIR__) . '/app/core/Router.php';

// --- Initialisation du routeur ---
$router = new Router();

// --- Déclaration des routes ---
$router->get('/', 'HomeController@index');
$router->get('/recherche', 'RechercheController@index');
$router->post('/recherche', 'RechercheController@search');
$router->get('/profil', 'ProfilController@index');
$router->get('/connexion', 'ConnexionController@index');
$router->get('/inscription', 'InscriptionController@index');
$router->get('/covoiturer', 'CovoiturerController@index');
$router->get('/historique', 'HistoriqueController@index');
$router->get('/contact', 'ContactController@index');
$router->get('/presse', 'MediaController@index');
$router->get('/article', 'ArticleController@index');

// Route de fallback (404)
$router->get('/404', 'ErrorController@notFound');

// --- Exécution du routeur ---
ob_start();
$router->run();
$content = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <?php include __DIR__ . '/includes/head.php'; ?>
</head>

<body class="d-flex flex-column min-vh-100">
  <?php include __DIR__ . '/includes/header.php'; ?>

  <!-- Contenu principal -->
  <main class="flex-grow-1">
    <?= $content ?>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <!-- Scripts -->
  <script src="/assets/js/bootstrap.bundle.min.js" defer></script>
  <script src="/assets/js/app.js" defer></script>

  <!-- Icônes sociales -->
  <div class="social-float" aria-label="Réseaux sociaux EcoRide">
    <a class="sf-link" href="https://www.facebook.com/" target="_blank" rel="noopener" aria-label="Facebook">
      <i class="bi bi-facebook"></i>
    </a>
    <a class="sf-link" href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="Instagram">
      <i class="bi bi-instagram"></i>
    </a>
    <a class="sf-link" href="https://twitter.com/" target="_blank" rel="noopener" aria-label="X / Twitter">
      <i class="bi bi-twitter-x"></i>
    </a>
  </div>
</body>
</html>
