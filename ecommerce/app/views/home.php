<div class="bande">
  <div class="bande-contenu">
    <?php foreach ($categories as $c): ?>
      <span><?= htmlspecialchars($c['nom']) ?></span>
    <?php endforeach; ?>
  </div>
</div>

<section class="univers">
  <div class="titre-ligne">
    <h2 class="titre-section">Quatre façons<br>de s'habiller.</h2>
    <p class="titre-intro">Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
  </div>
  <div class="univers-grille">
    <?php foreach ($categories as $i => $c): ?>
      <a href="/categorie/<?= $c['id'] ?>" class="univers-carte">
        <img src="/assets/images/<?= htmlspecialchars($c['image']) ?>" alt="<?= htmlspecialchars($c['nom']) ?>" class="univers-img">
        <span class="univers-legende">
          <span class="univers-nom"><?= htmlspecialchars($c['nom']) ?></span>
          <span class="univers-num"><?= sprintf('%02d', $i + 1) ?></span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>