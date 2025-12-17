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
        'errors' => ['You must be logged in to submit a review']
    ]);
    exit;
}

// Initialize variables
$doctor_id = $rating = $review_text = '';
$errors = [];
$success = false;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $doctor_id = $_POST['doctor_id'] ?? '';
    $rating = $_POST['rating'] ?? '';
    $review_text = trim($_POST['review_text'] ?? '');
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
    
    if (empty($rating)) {
        $errors[] = "Rating is required";
    } elseif (!is_numeric($rating) || $rating < 1 || $rating > 5) {
        $errors[] = "Rating must be between 1 and 5";
    }
    
    if (empty($review_text)) {
        $errors[] = "Review text is required";
    } elseif (strlen($review_text) < 10) {
        $errors[] = "Review text must be at least 10 characters";
    }
    
    // Check if user has already reviewed this doctor
    $stmt = $pdo->prepare("SELECT id FROM doctor_reviews WHERE user_id = ? AND doctor_id = ?");
    $stmt->execute([$user_id, $doctor_id]);
    if ($stmt->rowCount() > 0) {
        $errors[] = "You have already reviewed this doctor";
    }
    
    // If no errors, proceed with submission
    if (empty($errors)) {
        try {
            // Insert review data into database
            $stmt = $pdo->prepare("
                INSERT INTO doctor_reviews (
                    user_id, doctor_id, rating, review_text, created_at
                ) VALUES (?, ?, ?, ?, NOW())
            ");
            
            $stmt->execute([
                $user_id,
                $doctor_id,
                $rating,
                $review_text
            ]);
            
            // Get the review ID
            $review_id = $pdo->lastInsertId();
            
            // Update doctor's average rating
            $stmt = $pdo->prepare("
                UPDATE doctors 
                SET average_rating = (
                    SELECT AVG(rating) 
                    FROM doctor_reviews 
                    WHERE doctor_id = ?
                ),
                total_reviews = (
                    SELECT COUNT(*) 
                    FROM doctor_reviews 
                    WHERE doctor_id = ?
                )
                WHERE id = ?
            ");
            
            $stmt->execute([$doctor_id, $doctor_id, $doctor_id]);
            
            // Set success flag
            $success = true;
            
            // Return success response
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'review_id' => $review_id,
                'message' => 'Review submitted successfully!'
            ]);
            exit;
        } catch (PDOException $e) {
            error_log("Review Submission Error: " . $e->getMessage());
            $errors[] = "Submission failed. Please try again later.";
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