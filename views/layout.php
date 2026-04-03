<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusMarket - <?= $titre ?? 'Accueil' ?></title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">CampusMarket</a>
            <div class="nav-links">
                <a href="index.php?page=accueil">Annonces</a>
                <?php if (isset($_SESSION['user'])) : ?>
                    <a href="index.php?page=annonce&action=create">Publier</a>
                    <a href="index.php?page=profil">Mon profil</a>
                    <?php if ($_SESSION['user']['role'] === 'admin') : ?>
                        <a href="index.php?page=admin">Admin</a>
                    <?php endif; ?>
                    <a href="index.php?page=logout">Deconnexion</a>
                <?php else : ?>
                    <a href="index.php?page=login">Connexion</a>
                    <a href="index.php?page=register">Inscription</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="container">
        <?php if (isset($_SESSION['flash'])) : ?>
            <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
                <?= $_SESSION['flash']['message'] ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>
        <?= $contenu ?>
    </main>

    <footer class="footer">
        <p>CampusMarket &copy; <?= date('Y') ?></p>
    </footer>

</body>
</html>
