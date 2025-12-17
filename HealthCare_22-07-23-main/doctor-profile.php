<?php
session_start();

// Get doctor ID from URL parameter
$doctor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <title>Doctor Profile - AP4Health</title>
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 20px;
        }
        
        .profile-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid white;
            margin: 0 auto 20px;
            object-fit: cover;
        }
        
        .doctor-name {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .specialization {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .profile-content {
            padding: 40px;
        }
        
        .profile-section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        
        .info-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: #666;
        }
        
        .book-appointment-btn {
            background: #667eea;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        
        .book-appointment-btn:hover {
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
    
    <div class="profile-container">
        <div class="profile-header">
            <img src="assets/doctor-default.jpg" alt="Doctor" class="profile-image" id="doctor-image">
            <h1 class="doctor-name" id="doctor-name">Loading...</h1>
            <p class="specialization" id="doctor-specialization">Loading...</p>
        </div>
        
        <div class="profile-content">
            <div class="profile-section">
                <h2 class="section-title">Professional Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Qualifications</div>
                        <div class="info-value" id="doctor-qualifications">Loading...</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Experience</div>
                        <div class="info-value" id="doctor-experience">Loading...</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Rating</div>
                        <div class="info-value" id="doctor-rating">Loading...</div>
                    </div>
                </div>
            </div>
            
            <div class="profile-section">
                <h2 class="section-title">Contact Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value" id="doctor-email">Loading...</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Phone</div>
                        <div class="info-value" id="doctor-phone">Loading...</div>
                    </div>
                </div>
            </div>
            
            <div class="profile-section">
                <h2 class="section-title">About</h2>
                <div class="info-item">
                    <div class="info-value" id="doctor-bio">Loading...</div>
                </div>
            </div>
            
            <div style="text-align: center;">
                <a href="book-appointment.php" class="book-appointment-btn">Book Appointment</a>
            </div>
        </div>
    </div>

    <script>
        // Load doctor information
        function loadDoctorProfile() {
            const doctorId = <?php echo $doctor_id; ?>;
            
            if (doctorId === 0) {
                alert('Invalid doctor ID');
                window.location.href = 'index.php';
                return;
            }
            
            fetch(`process/get_doctors.php?id=${doctorId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.doctors.length > 0) {
                        const doctor = data.doctors[0];
                        
                        document.getElementById('doctor-name').textContent = doctor.name;
                        document.getElementById('doctor-specialization').textContent = doctor.specialization;
                        document.getElementById('doctor-qualifications').textContent = doctor.qualifications || 'Not specified';
                        document.getElementById('doctor-experience').textContent = doctor.experience ? `${doctor.experience} years` : 'Not specified';
                        document.getElementById('doctor-rating').textContent = doctor.rating_display || 'No ratings yet';
                        document.getElementById('doctor-email').textContent = doctor.email || 'Not available';
                        document.getElementById('doctor-phone').textContent = doctor.phone || 'Not available';
                        document.getElementById('doctor-bio').textContent = doctor.bio || 'No bio available';
                        
                        if (doctor.profile_image) {
                            document.getElementById('doctor-image').src = doctor.profile_image;
                        }
                    } else {
                        alert('Doctor not found');
                        window.location.href = 'index.php';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading doctor profile');
                });
        }
        
        document.addEventListener('DOMContentLoaded', loadDoctorProfile);
    </script>
</body>
</html> 