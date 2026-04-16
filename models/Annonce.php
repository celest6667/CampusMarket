<?php

class Annonce
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function creer($userId, $categorieId, $titre, $description, $prix, $etat)
    {
        $sql = "INSERT INTO annonces (user_id, categorie_id, titre, description, prix, etat)
                VALUES (:user_id, :categorie_id, :titre, :description, :prix, :etat)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'categorie_id' => $categorieId,
            'titre' => $titre,
            'description' => $description,
            'prix' => $prix,
            'etat' => $etat,
        ]);
        return $this->pdo->lastInsertId();
    }

    public function trouverParId($id)
    {
        $sql = "SELECT annonces.*, users.pseudo, categories.nom AS categorie_nom
                FROM annonces
                JOIN users ON annonces.user_id = users.id
                JOIN categories ON annonces.categorie_id = categories.id
                WHERE annonces.id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function rechercher($filtres = [], $tri = 'date_desc', $page = 1, $parPage = 12)
    {
        $conditions = [];
        $params = [];

        if (!empty($filtres['categorie_id'])) {
            $conditions[] = "annonces.categorie_id = :categorie_id";
            $params['categorie_id'] = $filtres['categorie_id'];
        }

        if (!empty($filtres['prix_min'])) {
            $conditions[] = "annonces.prix >= :prix_min";
            $params['prix_min'] = $filtres['prix_min'];
        }

        if (!empty($filtres['prix_max'])) {
            $conditions[] = "annonces.prix <= :prix_max";
            $params['prix_max'] = $filtres['prix_max'];
        }

        if (!empty($filtres['recherche'])) {
            $conditions[] = "(annonces.titre LIKE :recherche OR annonces.description LIKE :recherche)";
            $params['recherche'] = '%' . $filtres['recherche'] . '%';
        }

        $where = '';
        if (!empty($conditions)) {
            $where = 'WHERE ' . implode(' AND ', $conditions);
        }

        switch ($tri) {
            case 'prix_asc':
                $orderBy = 'annonces.prix ASC';
                break;
            case 'prix_desc':
                $orderBy = 'annonces.prix DESC';
                break;
            case 'date_asc':
                $orderBy = 'annonces.created_at ASC';
                break;
            default:
                $orderBy = 'annonces.created_at DESC';
                break;
        }

        $sqlCount = "SELECT COUNT(*) FROM annonces $where";
        $stmtCount = $this->pdo->prepare($sqlCount);
        $stmtCount->execute($params);
        $total = $stmtCount->fetchColumn();

        $offset = ($page - 1) * $parPage;

        $sql = "SELECT annonces.*, users.pseudo, categories.nom AS categorie_nom,
                (SELECT chemin FROM annonce_images WHERE annonce_images.annonce_id = annonces.id LIMIT 1) AS image_chemin
                FROM annonces
                JOIN users ON annonces.user_id = users.id
                JOIN categories ON annonces.categorie_id = categories.id
                $where
                ORDER BY $orderBy
                LIMIT $parPage OFFSET $offset";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $annonces = $stmt->fetchAll();

        return [
            'annonces' => $annonces,
            'total' => $total,
            'pages' => ceil($total / $parPage),
            'page' => $page,
        ];
    }

    public function modifier($id, $categorieId, $titre, $description, $prix, $etat)
    {
        $sql = "UPDATE annonces SET categorie_id = :categorie_id, titre = :titre,
                description = :description, prix = :prix, etat = :etat
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'categorie_id' => $categorieId,
            'titre' => $titre,
            'description' => $description,
            'prix' => $prix,
            'etat' => $etat,
            'id' => $id,
        ]);
    }

    public function supprimer($id)
    {
        $sql = "DELETE FROM annonces WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    public function parUtilisateur($userId)
    {
        $sql = "SELECT annonces.*, categories.nom AS categorie_nom
                FROM annonces
                JOIN categories ON annonces.categorie_id = categories.id
                WHERE annonces.user_id = :user_id
                ORDER BY annonces.created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function compterTotal()
    {
        $sql = "SELECT COUNT(*) FROM annonces";
        return $this->pdo->query($sql)->fetchColumn();
    }
}
