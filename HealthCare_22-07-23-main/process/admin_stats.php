<?php
require_once '../config/database.php';
header('Content-Type: application/json');

try {
    $users = $pdo->query('SELECT COUNT(*) FROM users WHERE is_active = 1')->fetchColumn();
    $doctors = $pdo->query('SELECT COUNT(*) FROM doctors WHERE is_available = 1')->fetchColumn();
    $appointments = $pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn();
    $pending = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'scheduled'")->fetchColumn();
    echo json_encode([
        'success' => true,
        'total_users' => (int)$users,
        'total_doctors' => (int)$doctors,
        'total_appointments' => (int)$appointments,
        'pending_appointments' => (int)$pending
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
