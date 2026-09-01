<?php
require_once 'model/Equipment.php';
require_once 'model/Category.php';

class EquipmentController {
    private $equipmentModel;
    private $categoryModel;

    public function __construct() {
        $this->equipmentModel = new Equipment();
        $this->categoryModel = new Category();
    }

    private function checkAccess($allowedRoles = ['responsable', 'agent']) {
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
        
        $filters = [];
        if (isset($_GET['search_nom'])) $filters['nom'] = $_GET['search_nom'];
        if (isset($_GET['search_categorie'])) $filters['id_categorie'] = $_GET['search_categorie'];
        if (isset($_GET['search_etat'])) $filters['etat'] = $_GET['search_etat'];
        if (isset($_GET['search_prix_max'])) $filters['prix_max'] = $_GET['search_prix_max'];
        if (isset($_GET['search_dispo'])) $filters['disponibilite'] = $_GET['search_dispo'];

        if (!empty(array_filter($filters))) {
            $equipments = $this->equipmentModel->searchEquipments($filters);
        } else {
            $equipments = $this->equipmentModel->getAllEquipments();
        }
        
        $categories = $this->categoryModel->getAllCategories();
        $error = isset($_GET['error']) ? $_GET['error'] : null;
        require 'view/backoffice/equipment/list.php';
    }

    public function detail($id) {
        $this->checkAccess();
        $equipment = $this->equipmentModel->getEquipmentById($id);
        if (!$equipment) {
            header('Location: index.php?action=list_equipments');
            exit();
        }
        require 'view/backoffice/equipment/detail.php';
    }

    public function add() {
        $this->checkAccess(['responsable']);
        $categories = $this->categoryModel->getAllCategories();
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom']);
            $description = trim($_POST['description']);
            $id_categorie = $_POST['id_categorie'];
            $prix_journalier = $_POST['prix_journalier'];
            $stock_actuel = (int)$_POST['stock_actuel'];
            $seuil_alerte = (int)$_POST['seuil_alerte'];
            $etat = $_POST['etat'];

            $valid_etats = ['disponible', 'en location', 'maintenance', 'endommagé'];

            if (empty($nom) || empty($id_categorie) || !is_numeric($prix_journalier) || $prix_journalier < 0 || $stock_actuel < 0 || $seuil_alerte < 0 || !in_array($etat, $valid_etats)) {
                $error = "Veuillez remplir tous les champs correctement avec des valeurs valides.";
            } else {
                try {
                    $this->equipmentModel->addEquipment($id_categorie, $nom, $description, $prix_journalier, $stock_actuel, $seuil_alerte, $etat);
                    header('Location: index.php?action=list_equipments');
                    exit();
                } catch (PDOException $e) {
                    $error = "Erreur lors de l'ajout de l'équipement.";
                }
            }
        }
        require 'view/backoffice/equipment/add.php';
    }

    public function edit($id) {
        $this->checkAccess(['responsable']);
        $equipment = $this->equipmentModel->getEquipmentById($id);
        $categories = $this->categoryModel->getAllCategories();
        $error = null;
        
        if (!$equipment) {
            header('Location: index.php?action=list_equipments');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom']);
            $description = trim($_POST['description']);
            $id_categorie = $_POST['id_categorie'];
            $prix_journalier = $_POST['prix_journalier'];
            $stock_actuel = (int)$_POST['stock_actuel'];
            $seuil_alerte = (int)$_POST['seuil_alerte'];
            $etat = $_POST['etat'];

            $valid_etats = ['disponible', 'en location', 'maintenance', 'endommagé'];

            if (empty($nom) || empty($id_categorie) || !is_numeric($prix_journalier) || $prix_journalier < 0 || $stock_actuel < 0 || $seuil_alerte < 0 || !in_array($etat, $valid_etats)) {
                $error = "Veuillez remplir tous les champs correctement avec des valeurs valides.";
            } else {
                try {
                    $this->equipmentModel->updateEquipment($id, $id_categorie, $nom, $description, $prix_journalier, $stock_actuel, $seuil_alerte, $etat);
                    header('Location: index.php?action=list_equipments');
                    exit();
                } catch (PDOException $e) {
                    $error = "Erreur lors de la modification.";
                }
            }
        }
        require 'view/backoffice/equipment/edit.php';
    }

    public function delete($id) {
        $this->checkAccess(['responsable']);
        try {
            $this->equipmentModel->deleteEquipment($id);
            header('Location: index.php?action=list_equipments');
        } catch (PDOException $e) {
            header('Location: index.php?action=list_equipments&error=impossible_delete');
        }
        exit();
    }

    // -------------------------------------------------------
    // FRONTOFFICE (Clients)
    // -------------------------------------------------------
    
    private function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit();
        }
    }

    public function home() {
        // Pour l'accueil, on peut prendre quelques équipements récents
        $equipments = $this->equipmentModel->getAllEquipments();
        $recent_equipments = array_slice($equipments, 0, 4);
        $categories = $this->categoryModel->getAllCategories();
        require 'view/frontoffice/home.php';
    }

    public function catalog() {
        $filters = [];
        if (isset($_GET['search_nom'])) $filters['nom'] = $_GET['search_nom'];
        if (isset($_GET['search_categorie'])) $filters['id_categorie'] = $_GET['search_categorie'];
        if (isset($_GET['search_prix_max'])) $filters['prix_max'] = $_GET['search_prix_max'];
        if (isset($_GET['search_dispo'])) $filters['disponibilite'] = $_GET['search_dispo'];

        if (!empty(array_filter($filters))) {
            $equipments = $this->equipmentModel->searchEquipments($filters);
        } else {
            $equipments = $this->equipmentModel->getAllEquipments();
        }
        
        $categories = $this->categoryModel->getAllCategories();
        require 'view/frontoffice/equipment/index.php';
    }

    public function catalogDetail($id) {
        $equipment = $this->equipmentModel->getEquipmentById($id);
        if (!$equipment) {
            header('Location: index.php?action=catalog');
            exit();
        }
        require 'view/frontoffice/equipment/details.php';
    }
}
?>
