<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'agent') {
    echo json_encode(['count' => 0]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS cnt FROM orders WHERE status='ready' AND agent_id IS NULL"
);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

echo json_encode(['count' => (int)$row['cnt']]);