<?php
session_start();
require_once 'config/db.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/DeliveryController.php';
require_once 'controllers/EarningsController.php';

$page = $_GET['page'] ?? 'login';


if (in_array($page, ['login', 'register'])) {
    $auth = new AuthController($conn);
    if ($page === 'register') $auth->register();
    else $auth->login();
    exit;
}

if ($page === 'logout') {
    session_destroy();
    header("Location: index.php?page=login");
    exit;
}


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'agent') {
    header("Location: index.php?page=login");
    exit;
}

$delivery = new DeliveryController($conn);
$earnings = new EarningsController($conn);

switch ($page) {
    case 'dashboard':   $delivery->dashboard();   break;
    case 'profile':     $delivery->profile();     break;
    case 'available':   $delivery->available();   break;
    case 'accept':      $delivery->accept();      break;
    case 'decline':     $delivery->decline();     break;
    case 'active':      $delivery->active();      break;
    case 'history':     $delivery->history();     break;
    case 'earnings':    $earnings->index();       break;
    default:
        header("Location: index.php?page=dashboard");
}