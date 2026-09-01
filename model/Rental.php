<?php
require_once 'connection.php';

class Rental {
    private $pdo;

    public function __construct() {
        $this->pdo = config::getConnexion();
    }

    // -------------------------------------------------------
    // Toutes les locations (BackOffice)
    // -------------------------------------------------------
    public function getAllRentals() {
        $stmt = $this->pdo->prepare("
            SELECT l.*, 
                   u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email,
                   e.nom AS equipement_nom, e.prix_journalier,
                   ll.quantite, ll.prix_unitaire
            FROM location l
            JOIN utilisateur u ON l.id_utilisateur = u.id_utilisateur
            JOIN ligne_location ll ON l.id_location = ll.id_location
            JOIN equipement e ON ll.id_equipement = e.id_equipement
            ORDER BY l.date_demande DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // -------------------------------------------------------
    // Locations d'un client spécifique (FrontOffice)
    // -------------------------------------------------------
    public function getRentalsByUser($id_utilisateur) {
        $stmt = $this->pdo->prepare("
            SELECT l.*, 
                   e.nom AS equipement_nom, e.prix_journalier,
                   ll.quantite, ll.prix_unitaire
            FROM location l
            JOIN ligne_location ll ON l.id_location = ll.id_location
            JOIN equipement e ON ll.id_equipement = e.id_equipement
            WHERE l.id_utilisateur = ?
            ORDER BY l.date_demande DESC
        ");
        $stmt->execute([$id_utilisateur]);
        return $stmt->fetchAll();
    }

    // -------------------------------------------------------
    // Détail d'une location
    // -------------------------------------------------------
    public function getRentalById($id) {
        $stmt = $this->pdo->prepare("
            SELECT l.*, 
                   u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email,
                   e.nom AS equipement_nom, e.prix_journalier, e.etat AS equipement_etat,
                   c.nom_categorie,
                   ll.quantite, ll.prix_unitaire, ll.id_equipement
            FROM location l
            JOIN utilisateur u ON l.id_utilisateur = u.id_utilisateur
            JOIN ligne_location ll ON l.id_location = ll.id_location
            JOIN equipement e ON ll.id_equipement = e.id_equipement
            JOIN categorie c ON e.id_categorie = c.id_categorie
            WHERE l.id_location = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // -------------------------------------------------------
    // Vérifier disponibilité de l'équipement
    // -------------------------------------------------------
    public function isEquipmentAvailable($id_equipement, $date_debut, $date_fin, $exclude_id = null) {
        // 1. Vérifier état et stock
        $stmtEq = $this->pdo->prepare("
            SELECT etat, stock_actuel FROM equipement WHERE id_equipement = ?
        ");
        $stmtEq->execute([$id_equipement]);
        $eq = $stmtEq->fetch();
        if (!$eq || $eq['etat'] !== 'disponible' || $eq['stock_actuel'] < 1) {
            return false;
        }

        // 2. Vérifier conflits de dates avec locations actives
        $query = "
            SELECT COUNT(*) FROM location l
            JOIN ligne_location ll ON l.id_location = ll.id_location
            WHERE ll.id_equipement = ?
              AND l.statut NOT IN ('annulée', 'terminée')
              AND NOT (l.date_fin < ? OR l.date_debut > ?)
        ";
        $params = [$id_equipement, $date_debut, $date_fin];
        if ($exclude_id) {
            $query .= " AND l.id_location != ?";
            $params[] = $exclude_id;
        }
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchColumn() == 0;
    }

    // -------------------------------------------------------
    // Créer une demande de location
    // -------------------------------------------------------
    public function createRental($id_utilisateur, $id_equipement, $date_debut, $date_fin, $quantite, $prix_unitaire, $montant_total) {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO location (id_utilisateur, date_debut, date_fin, statut, montant_total)
                VALUES (?, ?, ?, 'en attente', ?)
            ");
            $stmt->execute([$id_utilisateur, $date_debut, $date_fin, $montant_total]);
            $id_location = $this->pdo->lastInsertId();

            $stmtLigne = $this->pdo->prepare("
                INSERT INTO ligne_location (id_location, id_equipement, quantite, prix_unitaire)
                VALUES (?, ?, ?, ?)
            ");
            $stmtLigne->execute([$id_location, $id_equipement, $quantite, $prix_unitaire]);

            $this->pdo->commit();
            return $id_location;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // -------------------------------------------------------
    // Valider une location (Agent)
    // -------------------------------------------------------
    public function validateRental($id) {
        // Passer statut "validée" → "en cours" et mettre équipement "en location"
        $rental = $this->getRentalById($id);
        if (!$rental) return false;

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("UPDATE location SET statut = 'validée' WHERE id_location = ?");
            $stmt->execute([$id]);

            $stmtEq = $this->pdo->prepare("UPDATE equipement SET etat = 'en location' WHERE id_equipement = ?");
            $stmtEq->execute([$rental['id_equipement']]);

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // -------------------------------------------------------
    // Annuler une location
    // -------------------------------------------------------
    public function cancelRental($id) {
        $rental = $this->getRentalById($id);
        if (!$rental) return false;

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("UPDATE location SET statut = 'annulée' WHERE id_location = ?");
            $stmt->execute([$id]);

            // Remettre l'équipement disponible si il était en cours
            $stmtEq = $this->pdo->prepare("UPDATE equipement SET etat = 'disponible' WHERE id_equipement = ? AND etat = 'en location'");
            $stmtEq->execute([$rental['id_equipement']]);

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // -------------------------------------------------------
    // Enregistrer le retour
    // -------------------------------------------------------
    public function processReturn($id, $date_retour, $frais_additionnels, $etat_retour) {
        $rental = $this->getRentalById($id);
        if (!$rental) return false;

        $montant_final = $rental['montant_total'] + floatval($frais_additionnels);

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("
                UPDATE location 
                SET statut = 'terminée', date_retour_effective = ?, frais_additionnels = ?, montant_total = ?
                WHERE id_location = ?
            ");
            $stmt->execute([$date_retour, $frais_additionnels, $montant_final, $id]);

            // Mettre à jour l'état de l'équipement selon retour
            $nouvel_etat = ($etat_retour === 'endommagé' || $etat_retour === 'maintenance') ? $etat_retour : 'disponible';
            $stmtEq = $this->pdo->prepare("UPDATE equipement SET etat = ? WHERE id_equipement = ?");
            $stmtEq->execute([$nouvel_etat, $rental['id_equipement']]);

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    // -------------------------------------------------------
    // KPIs Dashboard
    // -------------------------------------------------------
    public function countByStatus($status) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM location WHERE statut = ?");
        $stmt->execute([$status]);
        return $stmt->fetchColumn();
    }

    public function getPendingReturns() {
        // Return rentals that are 'validée' (meaning in progress) and their return date is near or past
        $stmt = $this->pdo->query("
            SELECT l.*, 
                   u.nom AS client_nom, u.prenom AS client_prenom,
                   e.nom AS equipement_nom
            FROM location l
            JOIN utilisateur u ON l.id_utilisateur = u.id_utilisateur
            JOIN ligne_location ll ON l.id_location = ll.id_location
            JOIN equipement e ON ll.id_equipement = e.id_equipement
            WHERE l.statut = 'validée' 
            AND l.date_fin <= DATE_ADD(CURRENT_DATE, INTERVAL 2 DAY)
            ORDER BY l.date_fin ASC
        ");
        return $stmt->fetchAll();
    }
}
?>
