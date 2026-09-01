<?php
require_once 'connection.php';

class Category {
    private $pdo;

    public function __construct() {
        $this->pdo = config::getConnexion();
    }

    public function getAllCategories() {
        $stmt = $this->pdo->prepare("SELECT * FROM categorie ORDER BY nom_categorie ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCategoryById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM categorie WHERE id_categorie = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function addCategory($nom, $description) {
        $stmt = $this->pdo->prepare("INSERT INTO categorie (nom_categorie, description) VALUES (?, ?)");
        return $stmt->execute([$nom, $description]);
    }

    public function updateCategory($id, $nom, $description) {
        $stmt = $this->pdo->prepare("UPDATE categorie SET nom_categorie = ?, description = ? WHERE id_categorie = ?");
        return $stmt->execute([$nom, $description, $id]);
    }

    public function hasEquipments($id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM equipement WHERE id_categorie = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn() > 0;
    }

    public function deleteCategory($id) {
        if ($this->hasEquipments($id)) {
            return false;
        }
        $stmt = $this->pdo->prepare("DELETE FROM categorie WHERE id_categorie = ?");
        return $stmt->execute([$id]);
    }
}
?>
