<h2>Administration</h2>

<div style="display: flex; gap: 2rem; margin-bottom: 2rem;">
    <div class="card" style="padding: 1.5rem; flex: 1; text-align: center;">
        <h3><?= $totalUsers ?></h3>
        <p>Utilisateurs</p>
    </div>
    <div class="card" style="padding: 1.5rem; flex: 1; text-align: center;">
        <h3><?= $totalAnnonces ?></h3>
        <p>Annonces</p>
    </div>
</div>

<a href="index.php?page=admin&action=users" class="btn btn-primary" style="margin-bottom: 2rem; display: inline-block;">Gerer les utilisateurs</a>

<h3>Toutes les annonces</h3>
<table style="width: 100%; background: white; border-radius: 10px; overflow: hidden; border-collapse: collapse;">
    <thead style="background: #1a1a2e; color: white;">
        <tr>
            <th style="padding: 0.8rem; text-align: left;">Titre</th>
            <th style="padding: 0.8rem; text-align: left;">Auteur</th>
            <th style="padding: 0.8rem; text-align: left;">Prix</th>
            <th style="padding: 0.8rem; text-align: left;">Date</th>
            <th style="padding: 0.8rem; text-align: left;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($annonces['annonces'] as $annonce) : ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 0.8rem;"><?= htmlspecialchars($annonce['titre']) ?></td>
                <td style="padding: 0.8rem;"><?= htmlspecialchars($annonce['pseudo']) ?></td>
                <td style="padding: 0.8rem;"><?= number_format($annonce['prix'], 2, ',', ' ') ?> &euro;</td>
                <td style="padding: 0.8rem;"><?= date('d/m/Y', strtotime($annonce['created_at'])) ?></td>
                <td style="padding: 0.8rem;">
                    <a href="index.php?page=admin&action=deleteAnnonce&id=<?= $annonce['id'] ?>" class="btn btn-danger" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;" onclick="return confirm('Supprimer cette annonce ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
