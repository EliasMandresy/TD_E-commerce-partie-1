<section class="produits-entete">
  <div class="fil-ariane">
    <a href="/">Accueil</a> / <span class="fil-actuel"><?= htmlspecialchars($titre) ?></span>
  </div>
  <h1 class="produits-titre"><?= htmlspecialchars($titre) ?></h1>

  <nav class="filtres">
    <a href="/produits" class="<?= $active === null ? 'filtre-actif' : 'filtre' ?>">Tout</a>
    <?php foreach ($categories as $c): ?>
      <a href="/categorie/<?= $c['id'] ?>" class="<?= $active === (int) $c['id'] ? 'filtre-actif' : 'filtre' ?>"><?= htmlspecialchars($c['nom']) ?></a>
    <?php endforeach; ?>
  </nav>
</section>

<section class="liste-produits">
  <?php if (!$produits): ?>
    <p>Aucun produit pour le moment.</p>
  <?php else: ?>
    <div class="grille-produits">
      <?php foreach ($produits as $p): ?>
        <a href="/produit/<?= $p['id'] ?>" class="carte">
          <img class="produit-img" src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
          <span class="carte-ligne">
            <span class="carte-nom"><?= htmlspecialchars($p['nom']) ?></span>
            <span class="produit-prix">$<?= number_format($p['prix'], 2, '.', '') ?></span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>