<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data    = json_decode(file_get_contents('php://input'), true);
$action  = $data['action'] ?? '';
$item_id = (int)($data['item_id'] ?? 0);
$qty     = (int)($data['quantity'] ?? 1);

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($action === 'update' && $item_id) {
    if ($qty <= 0) {
        unset($_SESSION['cart'][$item_id]);
    } else {
        $_SESSION['cart'][$item_id] = $qty;
    }
    echo json_encode(['success' => true, 'cart_count' => count($_SESSION['cart'])]);

} elseif ($action === 'remove' && $item_id) {
    unset($_SESSION['cart'][$item_id]);
    echo json_encode(['success' => true, 'cart_count' => count($_SESSION['cart'])]);

} elseif ($action === 'count') {
    echo json_encode(['count' => count($_SESSION['cart'])]);

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}