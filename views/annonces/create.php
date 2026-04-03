<div class="auth-form">
    <h2>Publier une annonce</h2>

    <?php if ($erreur) : ?>
        <div class="alert alert-error"><?= $erreur ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=annonce&action=create" enctype="multipart/form-data">
        <div class="form-group">
            <label>Titre</label>
            <input type="text" name="titre" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" required></textarea>
        </div>
        <div class="form-group">
            <label>Prix (en euros)</label>
            <input type="number" name="prix" step="0.01" min="0" required>
        </div>
        <div class="form-group">
            <label>Categorie</label>
            <select name="categorie_id" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($categories as $cat) : ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Etat</label>
            <select name="etat">
                <option value="neuf">Neuf</option>
                <option value="bon" selected>Bon etat</option>
                <option value="correct">Correct</option>
                <option value="use">Use</option>
            </select>
        </div>
        <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Publier</button>
    </form>
</div>
