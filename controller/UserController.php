<?php
require_once 'model/UserModel.php';

class UserController {
    private $model;

    public function __construct() {
        $this->model = new UserModel();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['mot_de_passe'];
            $user = $this->model->login($email, $password);

            if ($user) {
                // Initialisation de la session
                $_SESSION['user_id'] = $user['id_utilisateur'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['nom'] . ' ' . $user['prenom'];
                header('Location: index.php');
                exit();
            } else {
                $error = "Email ou mot de passe incorrect.";
            }
        }
        require 'view/backoffice/user/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?action=login');
        exit();
    }

    public function list() {
        // Seuls responsable et agent peuvent voir la liste
        $this->checkAccess(['responsable', 'agent']);
        $users = $this->model->getAll();
        require 'view/backoffice/user/list.php';
    }

    public function add() {
        // Seul le responsable peut ajouter
        $this->checkAccess(['responsable']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = $_POST['nom'];
            $prenom = $_POST['prenom'];
            $email = $_POST['email'];
            $mdp = $_POST['mot_de_passe'];
            $role = $_POST['role'];
            $this->model->create($nom, $prenom, $email, $mdp, $role);
            header('Location: index.php?action=list_users');
            exit();
        }
        require 'view/backoffice/user/add.php';
    }

    public function edit($id) {
        $this->checkAccess(['responsable']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = $_POST['nom'];
            $prenom = $_POST['prenom'];
            $email = $_POST['email'];
            $role = $_POST['role'];
            $mdp = !empty($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : null;
            $this->model->update($id, $nom, $prenom, $email, $role, $mdp);
            header('Location: index.php?action=list_users');
            exit();
        }
        $user = $this->model->getById($id);
        require 'view/backoffice/user/edit.php';
    }

    public function delete($id) {
        $this->checkAccess(['responsable']);
        $this->model->delete($id);
        header('Location: index.php?action=list_users');
        exit();
    }

    // Fonction métier pour contrôler les accès
    private function checkAccess($allowedRoles) {
        if (!isset($_SESSION['user_role'])) {
            header('Location: index.php?action=login');
            exit();
        }
        if (!in_array($_SESSION['user_role'], $allowedRoles)) {
            die("Accès refusé. Vous n'avez pas les droits nécessaires pour accéder à cette page.");
        }
    }
}
