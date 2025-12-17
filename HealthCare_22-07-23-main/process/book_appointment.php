<?php
// Include database connection
require_once '../config/database.php';

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'errors' => ['You must be logged in to book an appointment']
    ]);
    exit;
}

// Initialize variables
$doctor_id = $appointment_date = $appointment_time = $reason = '';
$errors = [];
$success = false;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $doctor_id = $_POST['doctor_id'] ?? '';
    $appointment_date = $_POST['appointment_date'] ?? '';
    $appointment_time = $_POST['appointment_time'] ?? '';
    $reason = trim($_POST['reason'] ?? '');
    $user_id = $_SESSION['user_id'];
    
    // Validate form data
    if (empty($doctor_id)) {
        $errors[] = "Doctor selection is required";
    } else {
        // Check if doctor exists
        $stmt = $pdo->prepare("SELECT id FROM doctors WHERE id = ?");
        $stmt->execute([$doctor_id]);
        if ($stmt->rowCount() === 0) {
            $errors[] = "Selected doctor does not exist";
        }
    }
    
    if (empty($appointment_date)) {
        $errors[] = "Appointment date is required";
    } else {
        // Validate date format
        $date_obj = DateTime::createFromFormat('Y-m-d', $appointment_date);
        if (!$date_obj || $date_obj->format('Y-m-d') !== $appointment_date) {
            $errors[] = "Invalid date format";
        } else {
            // Check if date is in the future
            $today = new DateTime();
            $today->setTime(0, 0, 0);
            if ($date_obj < $today) {
                $errors[] = "Appointment date must be in the future";
            }
        }
    }
    
    if (empty($appointment_time)) {
        $errors[] = "Appointment time is required";
    }
    
    if (empty($reason)) {
        $errors[] = "Reason for appointment is required";
    }
    
    // If no errors, proceed with booking
    if (empty($errors)) {
        try {
            // Check if the time slot is available
            $stmt = $pdo->prepare("
                SELECT id FROM appointments 
                WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'cancelled'
            ");
            $stmt->execute([$doctor_id, $appointment_date, $appointment_time]);
            
            if ($stmt->rowCount() > 0) {
                $errors[] = "This time slot is already booked. Please select another time.";
            } else {
                // Insert appointment data into database
                $stmt = $pdo->prepare("
                    INSERT INTO appointments (
                        user_id, doctor_id, appointment_date, appointment_time, 
                        reason, status, created_at
                    ) VALUES (?, ?, ?, ?, ?, 'scheduled', NOW())
                ");
                
                $stmt->execute([
                    $user_id,
                    $doctor_id,
                    $appointment_date,
                    $appointment_time,
                    $reason
                ]);
                
                // Get the appointment ID
                $appointment_id = $pdo->lastInsertId();
                
                // Send confirmation email (placeholder for actual email sending)
                // sendAppointmentConfirmation($user_id, $doctor_id, $appointment_id);
                
                // Set success flag
                $success = true;
                
                // Return success response
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'appointment_id' => $appointment_id,
                    'message' => 'Appointment booked successfully!'
                ]);
                exit;
            }
        } catch (PDOException $e) {
            error_log("Appointment Booking Error: " . $e->getMessage());
            $errors[] = "Booking failed. Please try again later.";
        }
    }
}

// Return error response
header('Content-Type: application/json');
echo json_encode([
    'success' => false,
    'errors' => $errors
]);
exit;
?> 