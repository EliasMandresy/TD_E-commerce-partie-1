<section class="fiche">
  <div class="fiche-ariane">
    <a href="/">Accueil</a> &nbsp;/&nbsp; <a href="/produits">Produits</a> &nbsp;/&nbsp;
    <span class="fil-actuel"><?= htmlspecialchars($produit['nom']) ?></span>
  </div>

  <div class="fiche-grille">
    <div class="galerie">
      <img class="galerie-principale" src="/<?= htmlspecialchars($produit['photo']) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
    </div>

    <div class="fiche-infos">
      <a href="/categorie/<?= $produit['categorie_id'] ?>" class="fiche-categorie"><?= htmlspecialchars($produit['categorie_nom']) ?></a>
      <h1 class="fiche-titre"><?= htmlspecialchars($produit['nom']) ?></h1>
      <span class="fiche-prix">$<?= number_format($produit['prix'], 2, '.', '') ?></span>
      <p class="fiche-desc"><?= htmlspecialchars($produit['description']) ?></p>

      <div class="achat">
        <div class="achat-ligne">
          <span class="achat-label">Quantité</span>
          <div class="compteur">
            <button type="button" id="dec" class="btn-quantite" aria-label="Diminuer la quantité">−</button>
            <span id="qty" class="quantite">1</span>
            <button type="button" id="inc" class="btn-quantite" aria-label="Augmenter la quantité">+</button>
          </div>
        </div>
        <div class="total-ligne">
          <span>Total</span>
          <b id="total" class="total">$<?= number_format($produit['prix'], 2, '.', '') ?></b>
        </div>
        <button type="button" class="btn-ajouter">Ajouter au panier</button>
      </div>
    </div>
  </div>
</section>

<section class="similaires">
  <div class="similaires-entete">
    <h2 class="similaires-titre">Vous aimerez <em>aussi.</em></h2>
    <a href="/produits" class="lien-tous">Tous les produits</a>
  </div>
  <div class="similaires-grille">
    <?php foreach ($autres as $p): ?>
      <a href="/produit/<?= $p['id'] ?>" class="carte">
        <img class="produit-img" src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
        <span class="carte-ligne">
          <span class="similaire-nom"><?= htmlspecialchars($p['nom']) ?></span>
          <span class="produit-prix">$<?= number_format($p['prix'], 2, '.', '') ?></span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<script>
(function () {
  var q = 1, price = <?= (float) $produit['prix'] ?>;
  var qty = document.getElementById('qty'), total = document.getElementById('total');
  function maj() { qty.textContent = q; total.textContent = '$' + (price * q).toFixed(2); }
  document.getElementById('dec').addEventListener('click', function () { q = Math.max(1, q - 1); maj(); });
  document.getElementById('inc').addEventListener('click', function () { q = Math.min(99, q + 1); maj(); });
})();
</script>