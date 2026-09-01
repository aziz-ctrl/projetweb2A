<?php
require_once 'model/Category.php';

class CategoryController {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new Category();
    }

    // Protection des routes (Optionnelle selon le CDC, mais bien pour la sécurité)
    private function checkAccess($allowedRoles = ['responsable']) {
        if (!isset($_SESSION['user_role'])) {
            header('Location: index.php?action=login');
            exit();
        }
        if (!in_array($_SESSION['user_role'], $allowedRoles)) {
            header('Location: index.php?action=dashboard');
            exit();
        }
    }

    public function list() {
        $this->checkAccess();
        $categories = $this->categoryModel->getAllCategories();
        $error = isset($_GET['error']) ? $_GET['error'] : null;
        require 'view/backoffice/category/list.php';
    }

    public function add() {
        $this->checkAccess();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom_categorie']);
            $desc = trim($_POST['description']);

            if (!empty($nom)) {
                try {
                    $this->categoryModel->addCategory($nom, $desc);
                    header('Location: index.php?action=list_categories');
                    exit();
                } catch (PDOException $e) {
                    $error = "Erreur : Ce nom de catégorie existe peut-être déjà.";
                }
            } else {
                $error = "Le nom de la catégorie est obligatoire.";
            }
        }
        require 'view/backoffice/category/add.php';
    }

    public function edit($id) {
        $this->checkAccess();
        $category = $this->categoryModel->getCategoryById($id);
        
        if (!$category) {
            header('Location: index.php?action=list_categories');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom_categorie']);
            $desc = trim($_POST['description']);

            if (!empty($nom)) {
                try {
                    $this->categoryModel->updateCategory($id, $nom, $desc);
                    header('Location: index.php?action=list_categories');
                    exit();
                } catch (PDOException $e) {
                    $error = "Erreur : Impossible de modifier. Ce nom existe peut-être déjà.";
                }
            } else {
                $error = "Le nom de la catégorie est obligatoire.";
            }
        }
        require 'view/backoffice/category/edit.php';
    }

    public function delete($id) {
        $this->checkAccess();
        
        // Vérifier si la suppression est possible (vérifie les équipements liés)
        if ($this->categoryModel->hasEquipments($id)) {
            header('Location: index.php?action=list_categories&error=impossible_delete');
            exit();
        }

        $this->categoryModel->deleteCategory($id);
        header('Location: index.php?action=list_categories');
        exit();
    }
}
?>
