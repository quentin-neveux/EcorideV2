document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("search-form");
  const resultsContainer = document.getElementById("search-results");

  if (!form || !resultsContainer) return;

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    // 🔄 Spinner de chargement
    resultsContainer.innerHTML = `
      <div class="text-center my-5">
        <div class="spinner-border text-success" role="status"></div>
        <p class="mt-2 text-muted">Recherche en cours...</p>
      </div>
    `;

    // 🔧 Prépare les paramètres de la requête
    const params = new URLSearchParams(new FormData(form));

    try {
      const response = await fetch(`/backend/api/trajets-search.php?${params.toString()}`);

      if (!response.ok) throw new Error("Erreur réseau");
      const trajets = await response.json();

      if (!trajets || !trajets.length) {
        resultsContainer.innerHTML = `
          <p class="text-center text-muted mt-4">Aucun trajet trouvé pour cette recherche.</p>
        `;
        return;
      }

      // 🧩 Génération du HTML des trajets
      const html = trajets.map(t => `
        <div class="card shadow-sm border-0 rounded-4 my-3 mx-auto" style="max-width: 800px;">
          <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
            <div>
              <h5 class="mb-1">
                <span class="text-success">${t.ville_depart}</span>
                → ${t.ville_arrivee}
              </h5>
              <p class="mb-1 text-muted small">
                <i class="bi bi-calendar-event"></i>
                ${new Date(t.date_depart).toLocaleString("fr-FR", {
                  weekday: "short",
                  day: "2-digit",
                  month: "short",
                  hour: "2-digit",
                  minute: "2-digit"
                })}
              </p>
              <p class="mb-0 text-muted small">
                <i class="bi bi-person"></i>
                ${t.conducteur_prenom ?? ""} ${t.conducteur_nom ?? ""}
                — ${t.vehicule_marque ?? ""} ${t.vehicule_modele ?? ""}
                (${t.vehicule_places ?? "?"} places)
              </p>
            </div>
            <div class="text-end mt-3 mt-md-0">
              <h5 class="fw-bold text-success">
                ${Number(t.prix).toFixed(2)} €
              </h5>
              <button class="btn btn-ecoride mt-2">Réserver</button>
            </div>
          </div>
        </div>
      `).join("");

      // 🎨 Injection finale
      resultsContainer.innerHTML = html;

    } catch (error) {
      console.error(error);
      resultsContainer.innerHTML = `
        <p class="text-center text-danger mt-4">
          Une erreur est survenue lors de la recherche. Réessaie plus tard.
        </p>
      `;
    }
  });
});
