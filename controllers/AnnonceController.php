<?php

require_once 'models/Annonce.php';
require_once 'models/Categorie.php';

class AnnonceController
{
    private $pdo;
    private $annonceModel;
    private $categorieModel;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->annonceModel = new Annonce($pdo);
        $this->categorieModel = new Categorie($pdo);
    }

    // Page d'accueil avec liste des annonces
    public function index()
    {
        $filtres = [
            'categorie_id' => $_GET['categorie_id'] ?? '',
            'prix_min' => $_GET['prix_min'] ?? '',
            'prix_max' => $_GET['prix_max'] ?? '',
            'recherche' => $_GET['recherche'] ?? '',
        ];
        $tri = $_GET['tri'] ?? 'date_desc';
        $page = (int)($_GET['p'] ?? 1);

        $resultats = $this->annonceModel->rechercher($filtres, $tri, $page);
        $categories = $this->categorieModel->toutes();

        $titre = 'Accueil';
        ob_start();
        include 'views/annonces/index.php';
        $contenu = ob_get_clean();
        include 'views/layout.php';
    }

    // Detail d'une annonce
    public function show()
    {
        $id = (int)($_GET['id'] ?? 0);
        $annonce = $this->annonceModel->trouverParId($id);

        if (!$annonce) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Annonce introuvable.'];
            header('Location: index.php?page=accueil');
            exit;
        }

        // Recuperer les images de l'annonce
        $sql = "SELECT * FROM annonce_images WHERE annonce_id = :id ORDER BY position";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $images = $stmt->fetchAll();

        $titre = $annonce['titre'];
        ob_start();
        include 'views/annonces/show.php';
        $contenu = ob_get_clean();
        include 'views/layout.php';
    }

    // Creer une annonce
    public function create()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $erreur = '';
        $categories = $this->categorieModel->toutes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = $_POST['titre'] ?? '';
            $description = $_POST['description'] ?? '';
            $prix = $_POST['prix'] ?? 0;
            $categorieId = $_POST['categorie_id'] ?? 0;
            $etat = $_POST['etat'] ?? 'bon';

            if (empty($titre) || empty($description) || empty($prix) || empty($categorieId)) {
                $erreur = 'Tous les champs sont obligatoires.';
            } else {
                // Creer l'annonce
                $annonceId = $this->annonceModel->creer(
                    $_SESSION['user']['id'], $categorieId, $titre, $description, $prix, $etat
                );

                // Gerer l'upload d'image
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

                    if (in_array($ext, $extensions)) {
                        $nomFichier = uniqid() . '.' . $ext;
                        $chemin = 'public/uploads/' . $nomFichier;
                        move_uploaded_file($_FILES['image']['tmp_name'], $chemin);

                        // Sauvegarder en BDD
                        $sql = "INSERT INTO annonce_images (annonce_id, chemin) VALUES (:annonce_id, :chemin)";
                        $stmt = $this->pdo->prepare($sql);
                        $stmt->execute(['annonce_id' => $annonceId, 'chemin' => $chemin]);
                    }
                }

                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Annonce publiee !'];
                header('Location: index.php?page=annonce&action=show&id=' . $annonceId);
                exit;
            }
        }

        $titre = 'Publier une annonce';
        ob_start();
        include 'views/annonces/create.php';
        $contenu = ob_get_clean();
        include 'views/layout.php';
    }

    // Modifier une annonce
    public function edit()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $id = (int)($_GET['id'] ?? 0);
        $annonce = $this->annonceModel->trouverParId($id);

        // Verifier que c'est bien l'auteur
        if (!$annonce || $annonce['user_id'] != $_SESSION['user']['id']) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Action non autorisee.'];
            header('Location: index.php?page=accueil');
            exit;
        }

        $erreur = '';
        $categories = $this->categorieModel->toutes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = $_POST['titre'] ?? '';
            $description = $_POST['description'] ?? '';
            $prix = $_POST['prix'] ?? 0;
            $categorieId = $_POST['categorie_id'] ?? 0;
            $etat = $_POST['etat'] ?? 'bon';

            if (empty($titre) || empty($description) || empty($prix)) {
                $erreur = 'Tous les champs sont obligatoires.';
            } else {
                $this->annonceModel->modifier($id, $categorieId, $titre, $description, $prix, $etat);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Annonce modifiee !'];
                header('Location: index.php?page=annonce&action=show&id=' . $id);
                exit;
            }
        }

        $titre = 'Modifier l\'annonce';
        ob_start();
        include 'views/annonces/edit.php';
        $contenu = ob_get_clean();
        include 'views/layout.php';
    }

    // Supprimer une annonce
    public function delete()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $id = (int)($_GET['id'] ?? 0);
        $annonce = $this->annonceModel->trouverParId($id);

        // Seul l'auteur peut supprimer
        if (!$annonce || $annonce['user_id'] != $_SESSION['user']['id']) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Action non autorisee.'];
            header('Location: index.php?page=accueil');
            exit;
        }

        $this->annonceModel->supprimer($id);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Annonce supprimee.'];
        header('Location: index.php?page=accueil');
        exit;
    }
}
