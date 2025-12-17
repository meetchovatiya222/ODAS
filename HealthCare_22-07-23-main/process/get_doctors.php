<?php
require_once '../config/database.php';
header('Content-Type: application/json');

try {
    $stmt = $pdo->query('SELECT d.id as doctor_id, u.full_name, u.profile_image, u.email, u.phone, d.specialization, d.experience_years, d.education, d.bio, d.consultation_fee, d.average_rating, d.total_reviews FROM doctors d JOIN users u ON d.user_id = u.id WHERE d.is_available = 1');
    $doctors = $stmt->fetchAll();
    echo json_encode(['success' => true, 'doctors' => $doctors]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
