<?php

require_once 'models/User.php';

class AuthController
{
    private $pdo;
    private $userModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
    }

    // Page de connexion
    public function login()
    {
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            $user = $this->userModel->trouverParEmail($email);

            if ($user && $this->userModel->verifierMotDePasse($motDePasse, $user['password_hash'])) {
                if ($user['actif'] == 0) {
                    $erreur = 'Votre compte a ete desactive.';
                } else {
                    $_SESSION['user'] = [
                        'id' => $user['id'],
                        'pseudo' => $user['pseudo'],
                        'role' => $user['role'],
                    ];
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Bienvenue ' . $user['pseudo'] . ' !'];
                    header('Location: index.php?page=accueil');
                    exit;
                }
            } else {
                $erreur = 'Email ou mot de passe incorrect.';
            }
        }

        $titre = 'Connexion';
        ob_start();
        include 'views/auth/login.php';
        $contenu = ob_get_clean();
        include 'views/layout.php';
    }

    // Page d'inscription
    public function register()
    {
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pseudo = $_POST['pseudo'] ?? '';
            $email = $_POST['email'] ?? '';
            $motDePasse = $_POST['mot_de_passe'] ?? '';
            $confirmation = $_POST['confirmation'] ?? '';

            if (empty($pseudo) || empty($email) || empty($motDePasse)) {
                $erreur = 'Tous les champs sont obligatoires.';
            } elseif ($motDePasse !== $confirmation) {
                $erreur = 'Les mots de passe ne correspondent pas.';
            } elseif (strlen($motDePasse) < 6) {
                $erreur = 'Le mot de passe doit faire au moins 6 caracteres.';
            } elseif ($this->userModel->trouverParEmail($email)) {
                $erreur = 'Cet email est deja utilise.';
            } else {
                $this->userModel->creer($pseudo, $email, $motDePasse);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Inscription reussie ! Connectez-vous.'];
                header('Location: index.php?page=login');
                exit;
            }
        }

        $titre = 'Inscription';
        ob_start();
        include 'views/auth/register.php';
        $contenu = ob_get_clean();
        include 'views/layout.php';
    }

    // Deconnexion
    public function logout()
    {
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }

    // Page profil
    public function profil()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $erreur = '';
        $user = $this->userModel->trouverParId($_SESSION['user']['id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pseudo = $_POST['pseudo'] ?? '';
            $email = $_POST['email'] ?? '';

            if (empty($pseudo) || empty($email)) {
                $erreur = 'Tous les champs sont obligatoires.';
            } else {
                $this->userModel->modifier($user['id'], $pseudo, $email);
                $_SESSION['user']['pseudo'] = $pseudo;
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Profil mis a jour !'];
                header('Location: index.php?page=profil');
                exit;
            }
        }

        $titre = 'Mon profil';
        ob_start();
        include 'views/auth/profil.php';
        $contenu = ob_get_clean();
        include 'views/layout.php';
    }
}
