<?php

require_once 'models/User.php';
require_once 'models/Annonce.php';

class AdminController
{
    private $pdo;
    private $userModel;
    private $annonceModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
        $this->annonceModel = new Annonce($pdo);
    }

    // Verifier que c'est un admin
    private function verifierAdmin()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Acces refuse.'];
            header('Location: index.php?page=accueil');
            exit;
        }
    }

    // Dashboard admin
    public function dashboard()
    {
        $this->verifierAdmin();

        $totalUsers = count($this->userModel->tousLesUtilisateurs());
        $totalAnnonces = $this->annonceModel->compterTotal();
        $annonces = $this->annonceModel->rechercher([], 'date_desc', 1, 50);

        $titre = 'Administration';
        ob_start();
        include 'views/admin/dashboard.php';
        $contenu = ob_get_clean();
        include 'views/layout.php';
    }

    // Gestion des utilisateurs
    public function users()
    {
        $this->verifierAdmin();

        $users = $this->userModel->tousLesUtilisateurs();

        $titre = 'Gestion des utilisateurs';
        ob_start();
        include 'views/admin/users.php';
        $contenu = ob_get_clean();
        include 'views/layout.php';
    }

    // Activer/desactiver un utilisateur
    public function toggleUser()
    {
        $this->verifierAdmin();

        $id = (int)($_GET['id'] ?? 0);
        $this->userModel->toggleActif($id);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Utilisateur mis a jour.'];
        header('Location: index.php?page=admin&action=users');
        exit;
    }

    // Supprimer une annonce (par l'admin)
    public function deleteAnnonce()
    {
        $this->verifierAdmin();

        $id = (int)($_GET['id'] ?? 0);
        $this->annonceModel->supprimer($id);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Annonce supprimee.'];
        header('Location: index.php?page=admin');
        exit;
    }
}
