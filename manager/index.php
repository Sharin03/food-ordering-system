<?php
session_start();
require_once 'config/db.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/RestaurantController.php';
require_once 'controllers/MenuController.php';
require_once 'controllers/OrderController.php';
require_once 'controllers/AnalyticsController.php';

$page = $_GET['page'] ?? 'login';

if (in_array($page, ['login','register'])) {
    $auth = new AuthController($conn);
    $auth->$page(); exit;
}
if ($page === 'logout') {
    session_destroy();
    header("Location: index.php?page=login"); exit;
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'manager') {
    header("Location: index.php?page=login"); exit;
}

$restaurant = new RestaurantController($conn);
$menu       = new MenuController($conn);
$order      = new OrderController($conn);
$analytics  = new AnalyticsController($conn);

switch ($page) {
    case 'dashboard':          $order->dashboard();             break;
    case 'profile':            $restaurant->profile();          break;
    case 'menu_categories':    $menu->categories();             break;
    case 'menu_items':         $menu->items();                  break;
    case 'discounts':          $menu->discounts();              break;
    case 'orders':             $order->active();                break;
    case 'accept_order':       $order->accept();                break;
    case 'reject_order':       $order->reject();                break;
    case 'update_order':       $order->updateStatus();          break;
    case 'order_history':      $order->history();               break;
    case 'reviews':            $order->reviews();               break;
    case 'reply_review':       $order->replyReview();           break;
    case 'analytics':          $analytics->index();             break;
    case 'complaints':         $analytics->complaints();        break;
    default: header("Location: index.php?page=dashboard");
}