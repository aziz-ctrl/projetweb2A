<?php
require_once 'connection.php';

class Equipment {
    private $pdo;

    public function __construct() {
        $this->pdo = config::getConnexion();
    }

    public function getAllEquipments() {
        $stmt = $this->pdo->prepare("
            SELECT e.*, c.nom_categorie 
            FROM equipement e 
            JOIN categorie c ON e.id_categorie = c.id_categorie 
            ORDER BY e.nom ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function searchEquipments($filters = []) {
        $query = "
            SELECT e.*, c.nom_categorie 
            FROM equipement e 
            JOIN categorie c ON e.id_categorie = c.id_categorie 
            WHERE 1=1
        ";
        $params = [];

        if (!empty($filters['nom'])) {
            $query .= " AND e.nom LIKE ?";
            $params[] = '%' . $filters['nom'] . '%';
        }
        if (!empty($filters['id_categorie'])) {
            $query .= " AND e.id_categorie = ?";
            $params[] = $filters['id_categorie'];
        }
        if (!empty($filters['etat'])) {
            $query .= " AND e.etat = ?";
            $params[] = $filters['etat'];
        }
        if (!empty($filters['prix_max'])) {
            $query .= " AND e.prix_journalier <= ?";
            $params[] = $filters['prix_max'];
        }
        if (!empty($filters['disponibilite']) && $filters['disponibilite'] === 'oui') {
            $query .= " AND e.stock_actuel > 0";
        }

        $query .= " ORDER BY e.nom ASC";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getEquipmentById($id) {
        $stmt = $this->pdo->prepare("
            SELECT e.*, c.nom_categorie 
            FROM equipement e 
            JOIN categorie c ON e.id_categorie = c.id_categorie 
            WHERE e.id_equipement = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function addEquipment($id_categorie, $nom, $description, $prix_journalier, $stock_actuel, $seuil_alerte, $etat) {
        $stmt = $this->pdo->prepare("
            INSERT INTO equipement (id_categorie, nom, description, prix_journalier, stock_actuel, seuil_alerte, etat) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$id_categorie, $nom, $description, $prix_journalier, $stock_actuel, $seuil_alerte, $etat]);
    }

    public function updateEquipment($id, $id_categorie, $nom, $description, $prix_journalier, $stock_actuel, $seuil_alerte, $etat) {
        $stmt = $this->pdo->prepare("
            UPDATE equipement 
            SET id_categorie = ?, nom = ?, description = ?, prix_journalier = ?, stock_actuel = ?, seuil_alerte = ?, etat = ? 
            WHERE id_equipement = ?
        ");
        return $stmt->execute([$id_categorie, $nom, $description, $prix_journalier, $stock_actuel, $seuil_alerte, $etat, $id]);
    }

    public function deleteEquipment($id) {
        $stmt = $this->pdo->prepare("DELETE FROM equipement WHERE id_equipement = ?");
        return $stmt->execute([$id]);
    }

    // -------------------------------------------------------
    // KPIs Dashboard
    // -------------------------------------------------------
    public function countTotal() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM equipement");
        return $stmt->fetchColumn();
    }

    public function countByState($state) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM equipement WHERE etat = ?");
        $stmt->execute([$state]);
        return $stmt->fetchColumn();
    }

    public function getLowStockAlerts() {
        $stmt = $this->pdo->query("
            SELECT e.*, c.nom_categorie 
            FROM equipement e 
            JOIN categorie c ON e.id_categorie = c.id_categorie 
            WHERE e.stock_actuel <= e.seuil_alerte 
            ORDER BY (e.stock_actuel - e.seuil_alerte) ASC
        ");
        return $stmt->fetchAll();
    }
}
?>
