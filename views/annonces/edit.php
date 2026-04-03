<div class="auth-form">
    <h2>Modifier l'annonce</h2>

    <?php if ($erreur) : ?>
        <div class="alert alert-error"><?= $erreur ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=annonce&action=edit&id=<?= $annonce['id'] ?>">
        <div class="form-group">
            <label>Titre</label>
            <input type="text" name="titre" value="<?= htmlspecialchars($annonce['titre']) ?>" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" required><?= htmlspecialchars($annonce['description']) ?></textarea>
        </div>
        <div class="form-group">
            <label>Prix (en euros)</label>
            <input type="number" name="prix" step="0.01" min="0" value="<?= $annonce['prix'] ?>" required>
        </div>
        <div class="form-group">
            <label>Categorie</label>
            <select name="categorie_id" required>
                <?php foreach ($categories as $cat) : ?>
                    <option value="<?= $cat['id'] ?>" <?= $annonce['categorie_id'] == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Etat</label>
            <select name="etat">
                <option value="neuf" <?= $annonce['etat'] == 'neuf' ? 'selected' : '' ?>>Neuf</option>
                <option value="bon" <?= $annonce['etat'] == 'bon' ? 'selected' : '' ?>>Bon etat</option>
                <option value="correct" <?= $annonce['etat'] == 'correct' ? 'selected' : '' ?>>Correct</option>
                <option value="use" <?= $annonce['etat'] == 'use' ? 'selected' : '' ?>>Use</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Modifier</button>
    </form>
</div>
