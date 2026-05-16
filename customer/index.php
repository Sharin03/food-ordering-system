<?php
session_start();
require_once 'config/db.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/RestaurantController.php';
require_once 'controllers/CartController.php';
require_once 'controllers/OrderController.php';
require_once 'controllers/ProfileController.php';

$page = $_GET['page'] ?? 'login';

if (in_array($page, ['login', 'register'])) {
    $auth = new AuthController($conn);
    $auth->$page();
    exit;
}

if ($page === 'logout') {
    session_destroy();
    header("Location: index.php?page=login");
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: index.php?page=login");
    exit;
}

$restaurant = new RestaurantController($conn);
$cart       = new CartController($conn);
$order      = new OrderController($conn);
$profile    = new ProfileController($conn);

switch ($page) {
    case 'dashboard':          $restaurant->dashboard();        break;
    case 'restaurants':        $restaurant->browse();           break;
    case 'restaurant_detail':  $restaurant->detail();           break;
    case 'cart':               $cart->index();                  break;
    case 'cart_add':           $cart->add();                    break;
    case 'cart_remove':        $cart->remove();                 break;
    case 'checkout':           $order->checkout();              break;
    case 'order_confirm':      $order->confirm();               break;
    case 'order_history':      $order->history();               break;
    case 'track_order':        $order->track();                 break;
    case 'cancel_order':       $order->cancel();                break;
    case 'reorder':            $order->reorder();               break;
    case 'reviews':            $order->reviews();               break;
    case 'submit_review':      $order->submitReview();          break;
    case 'favourites':         $restaurant->favourites();       break;
    case 'toggle_favourite':   $restaurant->toggleFavourite();  break;
    case 'complaints':         $profile->complaints();          break;
    case 'profile':            $profile->index();               break;
    case 'addresses':          $profile->addresses();           break;
    default: header("Location: index.php?page=dashboard");
}