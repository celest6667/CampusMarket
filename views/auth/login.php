<div class="auth-form">
    <h2>Connexion</h2>

    <?php if ($erreur) : ?>
        <div class="alert alert-error"><?= $erreur ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=login">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" required>
        </div>
        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>

    <p style="margin-top: 1rem; text-align: center;">
        Pas encore inscrit ? <a href="index.php?page=register" style="color: #e94560;">Creer un compte</a>
    </p>
</div>
