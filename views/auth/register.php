<div class="auth-form">
    <h2>Inscription</h2>

    <?php if ($erreur) : ?>
        <div class="alert alert-error"><?= $erreur ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=register">
        <div class="form-group">
            <label>Pseudo</label>
            <input type="text" name="pseudo" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" required>
        </div>
        <div class="form-group">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="confirmation" required>
        </div>
        <button type="submit" class="btn btn-primary">S'inscrire</button>
    </form>

    <p style="margin-top: 1rem; text-align: center;">
        Deja inscrit ? <a href="index.php?page=login" style="color: #e94560;">Se connecter</a>
    </p>
</div>
