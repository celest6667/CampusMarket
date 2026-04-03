<h2>Gestion des utilisateurs</h2>

<a href="index.php?page=admin" style="color: #e94560; display: inline-block; margin-bottom: 1rem;">Retour au dashboard</a>

<table style="width: 100%; background: white; border-radius: 10px; overflow: hidden; border-collapse: collapse;">
    <thead style="background: #1a1a2e; color: white;">
        <tr>
            <th style="padding: 0.8rem; text-align: left;">Pseudo</th>
            <th style="padding: 0.8rem; text-align: left;">Email</th>
            <th style="padding: 0.8rem; text-align: left;">Role</th>
            <th style="padding: 0.8rem; text-align: left;">Statut</th>
            <th style="padding: 0.8rem; text-align: left;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u) : ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 0.8rem;"><?= htmlspecialchars($u['pseudo']) ?></td>
                <td style="padding: 0.8rem;"><?= htmlspecialchars($u['email']) ?></td>
                <td style="padding: 0.8rem;"><?= $u['role'] ?></td>
                <td style="padding: 0.8rem;"><?= $u['actif'] ? 'Actif' : 'Desactive' ?></td>
                <td style="padding: 0.8rem;">
                    <?php if ($u['role'] !== 'admin') : ?>
                        <a href="index.php?page=admin&action=toggleUser&id=<?= $u['id'] ?>" class="btn btn-danger" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;">
                            <?= $u['actif'] ? 'Desactiver' : 'Activer' ?>
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
