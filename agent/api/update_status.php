<?php
session_start();
require_once '../config/db.php';
require_once '../models/OrderModel.php';

header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'agent') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data     = json_decode(file_get_contents('php://input'), true);
$order_id = (int)($data['order_id'] ?? 0);
$status   = $data['status'] ?? '';
$agent_id = (int)$_SESSION['agent_id'];

if (!$order_id || !$status) {
    echo json_encode(['success' => false, 'message' => 'Missing data']);
    exit;
}

$model  = new OrderModel($conn);
$result = $model->updateStatus($order_id, $agent_id, $status);

echo json_encode(['success' => $result]);