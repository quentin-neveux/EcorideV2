<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$title = "Page introuvable | EcoRide";
?>

<section class="d-flex justify-content-center align-items-center min-vh-75 bg-light">
  <div class="card shadow-lg border-0 text-center p-4" style="max-width: 600px;">
    <div class="card-body">
      <h1 class="display-3 fw-bold text-danger mb-3">404</h1>
      <h2 class="mb-3 text-dark">Page introuvable</h2>
      <p class="text-muted mb-4">
        Oups… la page que vous cherchez n'existe pas ou a été déplacée.<br>
        Vérifiez l'URL ou revenez à l'accueil.
      </p>
      <a href="/" class="btn btn-ecoride">
        <i class="bi bi-house-door-fill me-2"></i> Retour à l'accueil
      </a>
    </div>
  </div>
</section>
