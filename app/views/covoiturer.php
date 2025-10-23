    <section class="eco-covoiturer py-5 bg-light">
      <div class="container text-center">
        <h2 class="fw-bold mb-4">Où voulez-vous aller&nbsp;?</h2>

        <!-- BARRE DE RECHERCHE -->
        <form id="search-form" action="index.php" method="get" 
        class="eco-searchbar d-flex align-items-center justify-content-between flex-nowrap shadow-sm mx-auto p-3 bg-white rounded-4"
        style="max-width: 1200px; width: 100%;">

      <input type="hidden" name="page" value="recherche">

      <!-- Départ -->
      <div class="d-flex align-items-center flex-grow-1 me-3 mb-2 mb-md-0">
        <i class="bi bi-geo-alt text-success me-2"></i>
        <input type="text" class="form-control border-0" name="ville_depart" placeholder="Départ" required>
      </div>

      <!-- Arrivée -->
      <div class="d-flex align-items-center flex-grow-1 me-3 mb-2 mb-md-0">
        <i class="bi bi-flag text-success me-2"></i>
        <input type="text" class="form-control border-0" name="ville_arrivee" placeholder="Destination" required>
      </div>

      <!-- Date -->
      <div class="d-flex align-items-center me-3 mb-2 mb-md-0">
        <i class="bi bi-calendar text-success me-2"></i>
        <input type="date" class="form-control border-0" name="date_depart">
      </div>

      <!-- Passagers -->
      <div class="d-flex align-items-center me-3 mb-2 mb-md-0" style="min-width: 120px;">
        <i class="bi bi-people text-success me-2"></i>
        <select name="passagers" class="form-select border-0">
          <?php for ($i = 1; $i <= 6; $i++): ?>
            <option value="<?= $i ?>"><?= $i ?> <?= $i === 1 ? 'passager' : 'passagers' ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <!-- Bouton -->
      <button type="submit" class="btn btn-success px-4 py-2 rounded-3 fw-semibold">Rechercher</button>
    </form>

    <div id="search-results" class="container mt-4"></div>

    <!-- Option -->
    <div class="form-check d-flex justify-content-center mt-4">
      <input class="form-check-input me-2" type="checkbox" value="" id="hebergements">
      <label class="form-check-label text-muted small" for="hebergements">
        Afficher les hébergements
      </label>
    </div>
  </div>
</section>
