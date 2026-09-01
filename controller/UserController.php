<?php
require_once 'model/UserModel.php';

class UserController {
    private $model;

    public function __construct() {
        $this->model = new UserModel();
    }

    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            /* Récupération des données soumises par le formulaire */
            $email    = $_POST['email'];
            $password = $_POST['mot_de_passe'];

            /* Appel au Modèle : vérification de l'email + password_verify() */
            $user = $this->model->login($email, $password);

            if ($user) {
                /* Connexion réussie : initialisation de la session PHP */
                $_SESSION['user_id']   = $user['id_utilisateur']; // ID unique de l'utilisateur
                $_SESSION['user_role'] = $user['role'];           // Rôle : client / agent / responsable
                $_SESSION['user_name'] = $user['nom'] . ' ' . $user['prenom']; // Nom affiché dans la barre
                header('Location: index.php'); // Redirection vers le tableau de bord
                exit();
            } else {
                /* Identifiants incorrects : message volontairement vague pour la sécurité */
                $error = "Email ou mot de passe incorrect.";
            }
        }
        /* Récupère le flag 'registered' passé en GET après une inscription réussie */
        $success = isset($_GET['success']) ? $_GET['success'] : null;
        require 'view/frontoffice/user/login.php'; /* Affichage de la vue Sign In */
    }

   
    public function register() {
        /* Si l'utilisateur est déjà connecté, pas besoin de s'inscrire à nouveau */
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit();
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            /* Nettoyage des entrées texte avec trim() (suppression espaces inutiles) */
            $nom         = trim($_POST['nom']);
            $prenom      = trim($_POST['prenom']);
            $email       = trim($_POST['email']);
            $mdp         = $_POST['mot_de_passe'];         /* Pas de trim() sur les mots de passe */
            $confirm_mdp = $_POST['confirm_mot_de_passe']; /* Pas de trim() sur les mots de passe */

            

              // Validation
            if (empty($nom) || empty($prenom) || empty($email) || empty($mdp) || empty($confirm_mdp)) {
                /* Tous les champs sont obligatoires */
                $error = "Tous les champs sont obligatoires.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                /* Validation format email avec filtre PHP natif */
                $error = "Format d'email invalide.";
            } elseif (strlen($mdp) < 6) {
                /* Longueur minimale du mot de passe : 6 caractères */
                $error = "Le mot de passe doit contenir au moins 6 caractères.";
            } elseif ($mdp !== $confirm_mdp) {
                /* Les deux champs password doivent être identiques */
                $error = "Passwords do not match.";
            } elseif ($this->model->checkEmailExists($email)) {
                /* Vérification en base de données : l'email est-il déjà utilisé ? */
                $error = "This email is already registered.";
            } else {
                /* Toutes les validations réussies → création du compte */
                // Création : Rôle forcé à 'client'
                try {
                    /* Le rôle 'client' est passé en dur, jamais depuis $_POST */
                    $this->model->create($nom, $prenom, $email, $mdp, 'client');
                    /* Redirection avec flag de succès pour afficher un message sur la page login */
                    // Redirection avec succès
                    header('Location: index.php?action=login&success=registered');
                    exit();
                } catch (PDOException $e) {
                    /* Erreur base de données : message générique (ne pas exposer les détails) */
                    $error = "Une erreur est survenue lors de la création de votre compte.";
                }
            }
        }
        require 'view/frontoffice/user/register.php'; /* Affichage de la vue Sign Up */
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
