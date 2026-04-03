<div style="max-width: 800px; margin: 0 auto;">
    <?php if (!empty($images)) : ?>
        <img src="<?= $images[0]['chemin'] ?>" alt="<?= htmlspecialchars($annonce['titre']) ?>" style="width: 100%; border-radius: 10px; max-height: 400px; object-fit: cover;">
    <?php endif; ?>

    <h2 style="margin-top: 1rem;"><?= htmlspecialchars($annonce['titre']) ?></h2>

    <span class="prix" style="font-size: 1.5rem;"><?= number_format($annonce['prix'], 2, ',', ' ') ?> &euro;</span>

    <p class="meta" style="margin: 0.5rem 0;">
        Categorie : <?= $annonce['categorie_nom'] ?> |
        Etat : <?= $annonce['etat'] ?> |
        Publiee par <?= htmlspecialchars($annonce['pseudo']) ?> le <?= date('d/m/Y', strtotime($annonce['created_at'])) ?>
    </p>

    <div style="margin-top: 1.5rem; line-height: 1.6;">
        <?= nl2br(htmlspecialchars($annonce['description'])) ?>
    </div>

    <!-- Boutons si c'est l'auteur -->
    <?php if (isset($_SESSION['user']) && $_SESSION['user']['id'] == $annonce['user_id']) : ?>
        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <a href="index.php?page=annonce&action=edit&id=<?= $annonce['id'] ?>" class="btn btn-primary">Modifier</a>
            <a href="index.php?page=annonce&action=delete&id=<?= $annonce['id'] ?>" class="btn btn-danger" onclick="return confirm('Supprimer cette annonce ?')">Supprimer</a>
        </div>
    <?php endif; ?>

    <a href="index.php?page=accueil" style="display: inline-block; margin-top: 1.5rem; color: #e94560;">Retour aux annonces</a>
</div>
