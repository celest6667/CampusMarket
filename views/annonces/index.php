<h2>Les annonces</h2>

<!-- Barre de recherche et filtres -->
<form method="GET" action="index.php" class="filtres">
    <input type="hidden" name="page" value="accueil">

    <div class="form-group">
        <label>Recherche</label>
        <input type="text" name="recherche" value="<?= htmlspecialchars($filtres['recherche']) ?>" placeholder="Mot-cle...">
    </div>

    <div class="form-group">
        <label>Categorie</label>
        <select name="categorie_id">
            <option value="">Toutes</option>
            <?php foreach ($categories as $cat) : ?>
                <option value="<?= $cat['id'] ?>" <?= $filtres['categorie_id'] == $cat['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Prix min</label>
        <input type="number" name="prix_min" value="<?= htmlspecialchars($filtres['prix_min']) ?>" placeholder="0">
    </div>

    <div class="form-group">
        <label>Prix max</label>
        <input type="number" name="prix_max" value="<?= htmlspecialchars($filtres['prix_max']) ?>" placeholder="1000">
    </div>

    <div class="form-group">
        <label>Trier par</label>
        <select name="tri">
            <option value="date_desc" <?= $tri == 'date_desc' ? 'selected' : '' ?>>Plus recentes</option>
            <option value="date_asc" <?= $tri == 'date_asc' ? 'selected' : '' ?>>Plus anciennes</option>
            <option value="prix_asc" <?= $tri == 'prix_asc' ? 'selected' : '' ?>>Prix croissant</option>
            <option value="prix_desc" <?= $tri == 'prix_desc' ? 'selected' : '' ?>>Prix decroissant</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Filtrer</button>
</form>

<!-- Grille des annonces -->
<?php if (empty($resultats['annonces'])) : ?>
    <p>Aucune annonce trouvee.</p>
<?php else : ?>
    <div class="annonces-grid">
        <?php foreach ($resultats['annonces'] as $annonce) : ?>
            <a href="index.php?page=annonce&action=show&id=<?= $annonce['id'] ?>" class="card">
                <?php
                // Chercher l'image de l'annonce
                $sqlImg = "SELECT chemin FROM annonce_images WHERE annonce_id = :id LIMIT 1";
                $stmtImg = $pdo->prepare($sqlImg);
                $stmtImg->execute(['id' => $annonce['id']]);
                $image = $stmtImg->fetch();
                ?>
                <?php if ($image) : ?>
                    <img src="<?= $image['chemin'] ?>" alt="<?= htmlspecialchars($annonce['titre']) ?>">
                <?php else : ?>
                    <img src="https://via.placeholder.com/400x200?text=Pas+d+image" alt="Pas d'image">
                <?php endif; ?>

                <div class="card-body">
                    <h3><?= htmlspecialchars($annonce['titre']) ?></h3>
                    <span class="prix"><?= number_format($annonce['prix'], 2, ',', ' ') ?> &euro;</span>
                    <p class="meta"><?= $annonce['categorie_nom'] ?> - <?= $annonce['pseudo'] ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($resultats['pages'] > 1) : ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $resultats['pages']; $i++) : ?>
                <?php if ($i == $resultats['page']) : ?>
                    <span class="active"><?= $i ?></span>
                <?php else : ?>
                    <a href="index.php?page=accueil&p=<?= $i ?>&recherche=<?= urlencode($filtres['recherche']) ?>&categorie_id=<?= $filtres['categorie_id'] ?>&prix_min=<?= $filtres['prix_min'] ?>&prix_max=<?= $filtres['prix_max'] ?>&tri=<?= $tri ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
