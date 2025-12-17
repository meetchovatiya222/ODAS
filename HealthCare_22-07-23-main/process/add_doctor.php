<?php
require_once '../config/database.php';
header('Content-Type: application/json');

function respond($success, $message)
{
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

try {
    // Validate required fields
    $required = ['full_name', 'email', 'phone', 'username', 'password', 'specialization', 'experience_years', 'education', 'consultation_fee'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            respond(false, "Missing required field: $field");
        }
    }

    // Check if username or email already exists
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
    $stmt->execute([$_POST['username'], $_POST['email']]);
    if ($stmt->fetch()) {
        respond(false, 'Username or email already exists.');
    }

    // Hash password
    $passwordHash = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Handle profile image upload
    $profileImagePath = null;
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('doctor_', true) . '.' . $ext;
        $targetDir = '../assets/';
        $targetFile = $targetDir . $filename;
        if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFile)) {
            respond(false, 'Failed to upload profile image.');
        }
        $profileImagePath = 'assets/' . $filename;
    }

    // Insert user
    $stmt = $pdo->prepare('INSERT INTO users (username, email, password, full_name, phone, account_type, profile_image, is_active, created_at) VALUES (?, ?, ?, ?, ?, "doctor", ?, 1, NOW())');
    $stmt->execute([
        $_POST['username'],
        $_POST['email'],
        $passwordHash,
        $_POST['full_name'],
        $_POST['phone'],
        $profileImagePath
    ]);
    $userId = $pdo->lastInsertId();

    // Insert doctor
    $stmt = $pdo->prepare('INSERT INTO doctors (user_id, specialization, experience_years, education, bio, consultation_fee, is_available, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, NOW())');
    $stmt->execute([
        $userId,
        $_POST['specialization'],
        $_POST['experience_years'],
        $_POST['education'],
        $_POST['bio'] ?? '',
        $_POST['consultation_fee']
    ]);
    $doctorId = $pdo->lastInsertId();

    // Insert availability
    $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    foreach ($days as $day) {
        $available = isset($_POST[$day . '_available']) ? 1 : 0;
        $start = $_POST[$day . '_start'] ?? null;
        $end = $_POST[$day . '_end'] ?? null;
        if ($available && $start && $end) {
            $stmt = $pdo->prepare('INSERT INTO doctor_availability (doctor_id, day_of_week, start_time, end_time, is_available, created_at) VALUES (?, ?, ?, ?, 1, NOW())');
            $stmt->execute([$doctorId, ucfirst($day), $start, $end]);
        }
    }

    respond(true, 'Doctor added successfully!');
} catch (Exception $e) {
    respond(false, 'Error: ' . $e->getMessage());
}
