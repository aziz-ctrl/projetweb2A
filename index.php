<?php
session_start();
require_once 'controller/UserController.php';
require_once 'controller/CategoryController.php';
require_once 'controller/EquipmentController.php';
require_once 'controller/RentalController.php';

// Routeur simple
$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

$userController = new UserController();
$categoryController = new CategoryController();
$equipmentController = new EquipmentController();
$rentalController = new RentalController();

switch ($action) {
    // ---- ROUTES USER ----
    case 'login':
        $userController->login();
        break;
    case 'register':
        $userController->register();
        break;
    case 'logout':
        $userController->logout();
        break;
    case 'list_users':
        $userController->list();
        break;
    case 'add_user':
        $userController->add();
        break;
    case 'edit_user':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $userController->edit($id);
        else header('Location: index.php?action=list_users');
        break;
    case 'delete_user':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $userController->delete($id);
        else header('Location: index.php?action=list_users');
        break;

    // ---- ROUTES CATEGORY ----
    case 'list_categories':
        $categoryController->list();
        break;
    case 'add_category':
        $categoryController->add();
        break;
    case 'edit_category':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $categoryController->edit($id);
        else header('Location: index.php?action=list_categories');
        break;
    case 'delete_category':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $categoryController->delete($id);
        else header('Location: index.php?action=list_categories');
        break;

    // ---- ROUTES EQUIPMENT ----
    case 'list_equipments':
        $equipmentController->list();
        break;
    case 'detail_equipment':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $equipmentController->detail($id);
        else header('Location: index.php?action=list_equipments');
        break;
    case 'add_equipment':
        $equipmentController->add();
        break;
    case 'edit_equipment':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $equipmentController->edit($id);
        else header('Location: index.php?action=list_equipments');
        break;
    case 'delete_equipment':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $equipmentController->delete($id);
        else header('Location: index.php?action=list_equipments');
        break;

    // ---- ROUTES RENTAL ----
    case 'list_rentals':
        $rentalController->listAll();
        break;
    case 'detail_rental':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $rentalController->detail($id);
        else header('Location: index.php?action=list_rentals');
        break;
    case 'validate_rental':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $rentalController->validate($id);
        else header('Location: index.php?action=list_rentals');
        break;
    case 'cancel_rental':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $rentalController->cancel($id);
        else header('Location: index.php?action=list_rentals');
        break;
    case 'return_rental':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $rentalController->returnEquipment($id);
        else header('Location: index.php?action=list_rentals');
        break;
    case 'pdf_contract':
        $id = isset($_GET['id']) ? intval($_GET['id']) : null;
        if ($id) $rentalController->generateContractPDF($id);
        else header('Location: index.php?action=list_rentals');
        break;
    case 'pdf_invoice':
        $id = isset($_GET['id']) ? intval($_GET['id']) : null;
        if ($id) $rentalController->generateInvoicePDF($id);
        else header('Location: index.php?action=list_rentals');
        break;
    case 'pdf_receipt':
        $id = isset($_GET['id']) ? intval($_GET['id']) : null;
        if ($id) $rentalController->generateReceiptPDF($id);
        else header('Location: index.php?action=list_rentals');
        break;

    // ---- ROUTES FRONT OFFICE RENTAL ----
    case 'my_rentals':
        $rentalController->myRentals();
        break;
    case 'request_rental':
        $rentalController->requestRental();
        break;

    // ---- ROUTES FRONTOFFICE (Clients) ----
    case 'home':
        $equipmentController->home();
        break;
    case 'catalog':
        $equipmentController->catalog();
        break;
    case 'catalog_detail':
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) $equipmentController->catalogDetail($id);
        else header('Location: index.php?action=catalog');
        break;

    case 'dashboard':
    default:
        if (!isset($_SESSION['user_role'])) {
            header('Location: index.php?action=login');
            exit();
        } elseif ($_SESSION['user_role'] == 'client') {
            header('Location: index.php?action=home');
            exit();
        } else {
            $equipmentModel = new Equipment();
            $rentalModel = new Rental();
            
            $total_equipments = $equipmentModel->countTotal();
            $available_equipments = $equipmentModel->countByState('disponible');
            $rented_equipments = $equipmentModel->countByState('en location');
            $maintenance_equipments = $equipmentModel->countByState('maintenance');
            $damaged_equipments = $equipmentModel->countByState('endommagé');
            
            $pending_rentals = $rentalModel->countByStatus('en attente');
            $active_rentals = $rentalModel->countByStatus('validée');
            
            $low_stock_alerts = $equipmentModel->getLowStockAlerts();
            $pending_returns = $rentalModel->getPendingReturns();
            
            require 'view/backoffice/dashboard.php';
        }
        break;
}
