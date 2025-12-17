<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <title>Doctor Reviews - AP4Health</title>
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 20px;
        }
        
        .reviews-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .page-header h1 {
            color: #667eea;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .page-header p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .review-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .review-card:hover {
            transform: translateY(-5px);
        }
        
        .review-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .reviewer-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 600;
            margin-right: 15px;
        }
        
        .reviewer-info h3 {
            margin: 0;
            color: #333;
            font-size: 1.1rem;
        }
        
        .reviewer-info p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 0.9rem;
        }
        
        .rating {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .stars {
            color: #fbbf24;
            font-size: 1.2rem;
            margin-right: 10px;
        }
        
        .rating-text {
            color: #666;
            font-weight: 600;
        }
        
        .review-text {
            color: #333;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .review-date {
            color: #999;
            font-size: 0.9rem;
        }
        
        .add-review-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .add-review-section h2 {
            color: #667eea;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .submit-btn {
            background: #667eea;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .submit-btn:hover {
            background: #5a6fd8;
        }
        
        .back-btn {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .back-btn:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <a href="index.php" class="back-btn">← Back to Home</a>
    
    <div class="reviews-container">
        <div class="page-header">
            <h1>Doctor Reviews</h1>
            <p>Read what our patients say about our doctors</p>
        </div>
        
        <div class="add-review-section">
            <h2>Add Your Review</h2>
            <form id="reviewForm">
                <div class="form-group">
                    <label for="doctor">Select Doctor</label>
                    <select id="doctor" name="doctor" required>
                        <option value="">Choose a doctor</option>
                        <!-- Doctors will be loaded dynamically -->
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="rating">Rating</label>
                    <select id="rating" name="rating" required>
                        <option value="">Select rating</option>
                        <option value="5">5 Stars - Excellent</option>
                        <option value="4">4 Stars - Very Good</option>
                        <option value="3">3 Stars - Good</option>
                        <option value="2">2 Stars - Fair</option>
                        <option value="1">1 Star - Poor</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="review">Your Review</label>
                    <textarea id="review" name="review" placeholder="Share your experience..." required></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Submit Review</button>
            </form>
        </div>
        
        <div class="reviews-grid" id="reviewsGrid">
            <!-- Reviews will be loaded dynamically -->
        </div>
    </div>

    <script>
        // Load doctors for the dropdown
        function loadDoctors() {
            fetch('process/get_doctors.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.doctors.length > 0) {
                        const doctorSelect = document.getElementById('doctor');
                        data.doctors.forEach(doctor => {
                            const option = document.createElement('option');
                            option.value = doctor.id;
                            option.textContent = doctor.name + ' - ' + doctor.specialization;
                            doctorSelect.appendChild(option);
                        });
                    }
                })
                .catch(error => {
                    console.error('Error loading doctors:', error);
                });
        }
        
        // Load reviews
        function loadReviews() {
            fetch('process/get_reviews.php')
                .then(response => response.json())
                .then(data => {
                    const reviewsGrid = document.getElementById('reviewsGrid');
                    reviewsGrid.innerHTML = '';
                    
                    if (data.success && data.reviews.length > 0) {
                        data.reviews.forEach(review => {
                            const reviewCard = createReviewCard(review);
                            reviewsGrid.appendChild(reviewCard);
                        });
                    } else {
                        reviewsGrid.innerHTML = '<p style="text-align: center; color: #666; grid-column: 1 / -1;">No reviews available yet.</p>';
                    }
                })
                .catch(error => {
                    console.error('Error loading reviews:', error);
                });
        }
        
        function createReviewCard(review) {
            const card = document.createElement('div');
            card.className = 'review-card';
            
            const stars = '★'.repeat(review.rating) + '☆'.repeat(5 - review.rating);
            
            card.innerHTML = `
                <div class="review-header">
                    <div class="reviewer-avatar">${review.reviewer_name.charAt(0).toUpperCase()}</div>
                    <div class="reviewer-info">
                        <h3>${review.reviewer_name}</h3>
                        <p>Reviewed Dr. ${review.doctor_name}</p>
                    </div>
                </div>
                <div class="rating">
                    <div class="stars">${stars}</div>
                    <div class="rating-text">${review.rating}/5</div>
                </div>
                <div class="review-text">${review.review_text}</div>
                <div class="review-date">${new Date(review.created_at).toLocaleDateString()}</div>
            `;
            
            return card;
        }
        
        // Handle review form submission
        document.getElementById('reviewForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('process/submit_review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Review submitted successfully!');
                    this.reset();
                    loadReviews();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while submitting the review.');
            });
        });
        
        // Load data when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadDoctors();
            loadReviews();
        });
    </script>
</body>
</html> 