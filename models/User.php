<?php

class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function creer($pseudo, $email, $motDePasse)
    {
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (pseudo, email, password_hash) VALUES (:pseudo, :email, :hash)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'pseudo' => $pseudo,
            'email' => $email,
            'hash' => $hash,
        ]);
        return $this->pdo->lastInsertId();
    }

    public function trouverParEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function trouverParId($id)
    {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function verifierMotDePasse($motDePasse, $hash)
    {
        return password_verify($motDePasse, $hash);
    }

    public function modifier($id, $pseudo, $email)
    {
        $sql = "UPDATE users SET pseudo = :pseudo, email = :email WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'pseudo' => $pseudo,
            'email' => $email,
            'id' => $id,
        ]);
    }

    public function tousLesUtilisateurs()
    {
        $sql = "SELECT * FROM users ORDER BY created_at DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function toggleActif($id)
    {
        $sql = "UPDATE users SET actif = NOT actif WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
}
