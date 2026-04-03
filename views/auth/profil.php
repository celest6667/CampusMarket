<div class="auth-form">
    <h2>Mon profil</h2>

    <?php if ($erreur) : ?>
        <div class="alert alert-error"><?= $erreur ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=profil">
        <div class="form-group">
            <label>Pseudo</label>
            <input type="text" name="pseudo" value="<?= htmlspecialchars($user['pseudo']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Modifier</button>
    </form>
</div>
