<?php
// app/views/recherche.php
?>
<section class="search-results container py-5">
  <h2 class="text-center mb-4">Résultats de votre recherche</h2>

  <?php if (!empty($_GET['ville_depart']) || !empty($_GET['ville_arrivee']) || !empty($_GET['date_depart'])): ?>
    <p class="text-center text-muted mb-4">
      <?php if (!empty($_GET['ville_depart'])): ?>
        <strong>Départ :</strong> <?= htmlspecialchars($_GET['ville_depart']) ?>
      <?php endif; ?>
      <?php if (!empty($_GET['ville_arrivee'])): ?>
        <strong> → Arrivée :</strong> <?= htmlspecialchars($_GET['ville_arrivee']) ?>
      <?php endif; ?>
      <?php if (!empty($_GET['date_depart'])): ?>
        <br><strong>Date :</strong> <?= htmlspecialchars($_GET['date_depart']) ?>
      <?php endif; ?>
    </p>
  <?php endif; ?>

  <?php if (empty($trajets)): ?>
    <p class="text-center text-muted">Aucun trajet ne correspond à votre recherche pour le moment.</p>
  <?php else: ?>
    <div class="row gy-4 justify-content-center">
      <?php foreach ($trajets as $t): ?>
        <div class="col-md-8">
          <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
              <div>
                <h5 class="mb-1">
                  <span class="text-success"><?= htmlspecialchars($t['ville_depart']) ?></span>
                  → <?= htmlspecialchars($t['ville_arrivee']) ?>
                </h5>
                <p class="mb-1 text-muted small">
                  <i class="bi bi-calendar-event"></i>
                  <?= date('d/m/Y H:i', strtotime($t['date_depart'])) ?>
                </p>
                <p class="mb-0 text-muted small">
                  <i class="bi bi-person"></i>
                  <?= htmlspecialchars($t['conducteur_prenom'] . ' ' . $t['conducteur_nom']) ?><br>
                  <i class="bi bi-car-front"></i>
                  <?= htmlspecialchars($t['vehicule_marque'] . ' ' . $t['vehicule_modele']) ?>
                  — <?= (int)$t['vehicule_places'] ?> places disponibles
                </p>
              </div>
              <div class="text-end mt-3 mt-md-0">
                <h5 class="fw-bold text-success">
                  <?= number_format($t['prix'], 2, ',', ' ') ?> €
                </h5>
                <a href="#" class="btn btn-ecoride mt-2">Réserver</a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
