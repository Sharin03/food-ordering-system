<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'agent') {
    echo json_encode(['success' => false]);
    exit;
}

$data     = json_decode(file_get_contents('php://input'), true);
$status   = (int)($data['is_online'] ?? 0);
$agent_id = (int)$_SESSION['agent_id'];

$stmt = $conn->prepare("UPDATE delivery_agents SET is_online=? WHERE id=?");
$stmt->bind_param("ii", $status, $agent_id);
$stmt->execute();

echo json_encode(['success' => true, 'is_online' => $status]);