<footer class="pied" id="contact">
  <div class="pied-grille">
    <div>
      <div class="pied-marque">Hexashop</div>
      <p class="pied-adresse">
        165 Avenue des Champs<br>
        75008 Paris, France
      </p>
      <p class="pied-texte">hello@hexashop.com</p>
    </div>

    <div class="pied-colonne">
      <span class="pied-titre">Boutique</span>
      <?php foreach ($categories as $c): ?>
        <a href="/categorie/<?= $c['id'] ?>" class="pied-lien"><?= htmlspecialchars($c['nom']) ?></a>
      <?php endforeach; ?>
      <a href="/produits" class="pied-lien">Tous les produits</a>
    </div>

    <div class="pied-colonne">
      <span class="pied-titre">Informations</span>
      <a href="#" class="pied-lien">À propos</a>
      <a href="#contact" class="pied-lien">Contact</a>
      <a href="#" class="pied-lien">Livraison</a>
      <a href="#" class="pied-lien">Retours</a>
    </div>

    <div class="pied-colonne">
      <span class="pied-titre">Aide</span>
      <a href="#" class="pied-lien">FAQ</a>
      <a href="#" class="pied-lien">Suivi de commande</a>
      <a href="#" class="pied-lien">Mentions légales</a>
    </div>
  </div>

  <div class="pied-copyright">
    © 2026 Hexashop. Tous droits réservés.
  </div>
</footer>