<?php

session_start();

require_once 'config/database.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/AnnonceController.php';
require_once 'controllers/AdminController.php';

$page = $_GET['page'] ?? 'accueil';
$action = $_GET['action'] ?? 'index';

switch ($page) {

    case 'login':
        $controller = new AuthController($pdo);
        $controller->login();
        break;

    case 'register':
        $controller = new AuthController($pdo);
        $controller->register();
        break;

    case 'logout':
        $controller = new AuthController($pdo);
        $controller->logout();
        break;

    case 'profil':
        $controller = new AuthController($pdo);
        $controller->profil();
        break;

    case 'accueil':
        $controller = new AnnonceController($pdo);
        $controller->index();
        break;

    case 'annonce':
        $controller = new AnnonceController($pdo);
        if ($action === 'show') {
            $controller->show();
        } elseif ($action === 'create') {
            $controller->create();
        } elseif ($action === 'edit') {
            $controller->edit();
        } elseif ($action === 'delete') {
            $controller->delete();
        } else {
            $controller->index();
        }
        break;

    case 'admin':
        $controller = new AdminController($pdo);
        if ($action === 'users') {
            $controller->users();
        } elseif ($action === 'deleteAnnonce') {
            $controller->deleteAnnonce();
        } elseif ($action === 'toggleUser') {
            $controller->toggleUser();
        } else {
            $controller->dashboard();
        }
        break;

    default:
        http_response_code(404);
        echo "<h1>Page non trouvee</h1>";
        break;
}
