<?php
session_start();
require_once '../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'manager') {
    echo json_encode(['count' => 0]); exit;
}

$restaurant_id = $_SESSION['restaurant_id'];
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS cnt FROM orders WHERE restaurant_id=? AND status='pending'"
);
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
echo json_encode(['count' => (int)$row['cnt']]);