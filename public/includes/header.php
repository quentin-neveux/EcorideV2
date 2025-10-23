<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Retourne "active text-success" si l'URL courante correspond à $path.
 * $path doit être au format "/recherche", "/profil", etc. ("/" pour l'accueil).
 */
function is_active(string $path): string {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    // Normalisation: retire trailing slash sauf la racine
    $normalize = function ($p) { return rtrim($p, '/') ?: '/'; };
    return $normalize($uri) === $normalize($path) ? 'active text-success' : 'text-white';
}
?>

<nav class="navbar navbar-expand-lg sticky-top navbar-dark">
  <div class="container d-flex align-items-center">

    <!-- Logo EcoRide -->
    <div class="navbar-brand-container d-flex align-items-center">
      <h2 class="navbar-brand-text mb-0">
        <a href="/" class="navbar-brand-link text-decoration-none">
          EcoRide
        </a>
      </h2>
    </div>

    <!-- Burger (mobile) -->
    <button class="navbar-toggler ms-auto" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Liens de navigation -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav mb-2 mb-lg-0 align-items-center">

        <?php if (!empty($_SESSION['prenom'])): ?>
          <!-- Utilisateur connecté -->
          <li class="nav-item mx-3">
            <span class="nav-link text-white">
              Bonjour <?= htmlspecialchars($_SESSION['prenom']) ?>
            </span>
          </li>

          <li class="nav-item mx-3">
            <a href="/profil"
               class="nav-link <?= is_active('/profil') ?>">
               Mon profil
            </a>
          </li>

          <li class="nav-item mx-3">
            <a href="/mes-trajets"
               class="nav-link <?= is_active('/mes-trajets') ?>">
               Mes trajets
            </a>
          </li>

          <li class="nav-item mx-3">
            <a href="/historique"
               class="nav-link <?= is_active('/historique') ?>">
               Historique
            </a>
          </li>

          <li class="nav-item mx-3">
            <!-- TODO: brancher sur une route /logout -->
            <a id="logoutLink" href="/logout" class="nav-link text-danger fw-semibold">
              Déconnexion
            </a>
          </li>

        <?php else: ?>
          <!-- Utilisateur non connecté -->
          <li class="nav-item mx-3">
            <a href="/covoiturer"
               class="nav-link <?= is_active('/covoiturer') ?>">
               Covoiturer
            </a>
          </li>

          <!-- <li class="nav-item mx-3">
            <a href="/recherche"
               class="nav-link <?= is_active('/recherche') ?>">
               Rechercher
            </a>
          </li> -->

          <li class="nav-item mx-3">
            <a href="/presse"
               class="nav-link <?= is_active('/presse') ?>">
               On parle de nous
            </a>
          </li>

          <li class="nav-item mx-3">
            <a href="/inscription"
               class="nav-link <?= is_active('/inscription') ?>">
               Rejoignez-nous !
            </a>
          </li>

          <li class="nav-item mx-3">
            <a href="/connexion"
               class="nav-link <?= is_active('/connexion') ?>">
               Connexion
            </a>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
