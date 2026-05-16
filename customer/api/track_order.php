<?php
session_start();
require_once '../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['error' => 'Unauthorized']); exit;
}

$order_id = (int)($_GET['order_id'] ?? 0);
$user_id  = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT status FROM orders WHERE id=? AND customer_id=?"
);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

echo json_encode(['status' => $row['status'] ?? 'unknown']);