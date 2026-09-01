<?php
require_once 'model/Rental.php';
require_once 'model/Equipment.php';

class RentalController {
    private $rentalModel;
    private $equipmentModel;

    public function __construct() {
        $this->rentalModel = new Rental();
        $this->equipmentModel = new Equipment();
    }

    private function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit();
        }
    }

    private function requireRole($roles) {
        $this->requireLogin();
        if (!in_array($_SESSION['user_role'], (array)$roles)) {
            header('Location: index.php?action=dashboard');
            exit();
        }
    }

    // -------------------------------------------------------
    // BackOffice : liste toutes les locations
    // -------------------------------------------------------
    public function listAll() {
        $this->requireRole(['agent', 'responsable']);
        $rentals = $this->rentalModel->getAllRentals();
        require 'view/backoffice/rental/list.php';
    }

    // -------------------------------------------------------
    // BackOffice : détail d'une location
    // -------------------------------------------------------
    public function detail($id) {
        $this->requireRole(['agent', 'responsable']);
        $rental = $this->rentalModel->getRentalById($id);
        if (!$rental) {
            header('Location: index.php?action=list_rentals');
            exit();
        }
        require 'view/backoffice/rental/detail.php';
    }

    // -------------------------------------------------------
    // BackOffice : valider une location
    // -------------------------------------------------------
    public function validate($id) {
        $this->requireRole(['agent', 'responsable']);
        $rental = $this->rentalModel->getRentalById($id);
        if (!$rental || $rental['statut'] !== 'en attente') {
            header('Location: index.php?action=list_rentals&error=invalid_action');
            exit();
        }
        $available = $this->rentalModel->isEquipmentAvailable(
            $rental['id_equipement'], $rental['date_debut'], $rental['date_fin'], $id
        );
        if (!$available) {
            header('Location: index.php?action=list_rentals&error=not_available');
            exit();
        }
        $this->rentalModel->validateRental($id);
        header('Location: index.php?action=list_rentals&success=validated');
        exit();
    }

    // -------------------------------------------------------
    // BackOffice : annuler une location
    // -------------------------------------------------------
    public function cancel($id) {
        $this->requireRole(['agent', 'responsable']);
        $this->rentalModel->cancelRental($id);
        header('Location: index.php?action=list_rentals&success=cancelled');
        exit();
    }

    // -------------------------------------------------------
    // BackOffice : formulaire + enregistrement du retour
    // -------------------------------------------------------
    public function returnEquipment($id) {
        $this->requireRole(['agent', 'responsable']);
        $rental = $this->rentalModel->getRentalById($id);
        if (!$rental || $rental['statut'] !== 'validée') {
            header('Location: index.php?action=list_rentals&error=invalid_action');
            exit();
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $date_retour = $_POST['date_retour'];
            $frais = floatval($_POST['frais_additionnels']);
            $etat_retour = $_POST['etat_retour'];
            $etats_valides = ['disponible', 'maintenance', 'endommagé'];

            if (empty($date_retour) || !in_array($etat_retour, $etats_valides) || $frais < 0) {
                $error = "Veuillez remplir correctement tous les champs.";
            } else if ($date_retour < $rental['date_debut']) {
                $error = "La date de retour ne peut pas être antérieure à la date de début.";
            } else {
                $this->rentalModel->processReturn($id, $date_retour, $frais, $etat_retour);
                header('Location: index.php?action=list_rentals&success=returned');
                exit();
            }
        }
        require 'view/backoffice/rental/return.php';
    }

    // -------------------------------------------------------
    // FrontOffice : mes locations (client)
    // -------------------------------------------------------
    public function myRentals() {
        $this->requireLogin();
        $rentals = $this->rentalModel->getRentalsByUser($_SESSION['user_id']);
        require 'view/frontoffice/rental/my_rentals.php';
    }

    // -------------------------------------------------------
    // FrontOffice : créer une demande de location
    // -------------------------------------------------------
    public function requestRental() {
        $this->requireLogin();
        $error = null;
        $equipment = null;

        // Pré-sélection d'un équipement si fourni via GET
        $id_equipement = isset($_GET['id_equipement']) ? intval($_GET['id_equipement']) : null;
        if ($id_equipement) {
            $equipment = $this->equipmentModel->getEquipmentById($id_equipement);
        }

        // Récupérer équipements disponibles pour le select
        $equipments = $this->equipmentModel->searchEquipments(['etat' => 'disponible']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_equipement = intval($_POST['id_equipement']);
            $date_debut    = $_POST['date_debut'];
            $date_fin      = $_POST['date_fin'];
            $quantite      = 1;

            // Validations côté serveur
            if (empty($id_equipement) || empty($date_debut) || empty($date_fin)) {
                $error = "Tous les champs sont obligatoires.";
            } elseif ($date_fin < $date_debut) {
                $error = "La date de fin ne peut pas être antérieure à la date de début.";
            } elseif ($date_debut < date('Y-m-d')) {
                $error = "La date de début ne peut pas être dans le passé.";
            } else {
                $eq = $this->equipmentModel->getEquipmentById($id_equipement);
                if (!$eq) {
                    $error = "Équipement introuvable.";
                } elseif (!$this->rentalModel->isEquipmentAvailable($id_equipement, $date_debut, $date_fin)) {
                    $error = "Cet équipement n'est pas disponible pour les dates sélectionnées.";
                } else {
                    $nb_jours = (strtotime($date_fin) - strtotime($date_debut)) / 86400 + 1;
                    $prix_unitaire = $eq['prix_journalier'];
                    $montant_total = $nb_jours * $prix_unitaire * $quantite;

                    try {
                        $this->rentalModel->createRental(
                            $_SESSION['user_id'], $id_equipement, $date_debut, $date_fin,
                            $quantite, $prix_unitaire, $montant_total
                        );
                        header('Location: index.php?action=my_rentals&success=created');
                        exit();
                    } catch (PDOException $e) {
                        $error = "Erreur lors de la création de la demande. Veuillez réessayer.";
                    }
                }
            }
        }
        require 'view/frontoffice/rental/request.php';
    }
    // -------------------------------------------------------
    // PDF Generation
    // -------------------------------------------------------
    private function getPdfRentalOrError($id) {
        $rental = $this->rentalModel->getRentalById($id);
        if (!$rental) {
            die("<div style='font-family:sans-serif; padding:20px; color:#991b1b; background:#fee2e2; border:1px solid #fecaca; border-radius:8px; max-width:600px; margin:40px auto;'>⚠ Erreur : Cette location est introuvable.</div>");
        }
        if ($_SESSION['user_role'] === 'client' && $rental['id_utilisateur'] != $_SESSION['user_id']) {
            die("<div style='font-family:sans-serif; padding:20px; color:#991b1b; background:#fee2e2; border:1px solid #fecaca; border-radius:8px; max-width:600px; margin:40px auto;'>⚠ Erreur : Vous n'êtes pas autorisé à consulter ce document.</div>");
        }
        return $rental;
    }

    public function generateContractPDF($id) {
        $this->requireLogin();
        $rental = $this->getPdfRentalOrError($id);
        require_once 'utils/PdfGenerator.php';
        DocumentGenerator::generateContract($rental);
    }

    public function generateInvoicePDF($id) {
        $this->requireLogin();
        $rental = $this->getPdfRentalOrError($id);
        require_once 'utils/PdfGenerator.php';
        DocumentGenerator::generateInvoice($rental);
    }

    public function generateReceiptPDF($id) {
        $this->requireLogin();
        $rental = $this->getPdfRentalOrError($id);
        require_once 'utils/PdfGenerator.php';
        DocumentGenerator::generateReceipt($rental);
    }
}
?>
