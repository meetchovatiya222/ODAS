<?php
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="styles.css" />
    <title>Add New Doctor - AP4Health</title>
    <style>
        body {
            background: #f4f6fb;
            margin: 0;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            z-index: 200;
        }

        .navbar-logo {
            font-size: 1.7rem;
            font-weight: 700;
            color: #667eea;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-logo span {
            color: #fb923c;
        }

        .navbar-profile {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .navbar-profile .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #667eea;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .navbar-profile .admin-name {
            font-weight: 600;
            color: #667eea;
        }

        .navbar-profile .logout-btn {
            background: #fb923c;
            color: #fff;
            border: none;
            border-radius: 20px;
            padding: 8px 22px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .navbar-profile .logout-btn:hover {
            background: #e07c1b;
        }

        .sidebar {
            position: fixed;
            top: 64px;
            left: 0;
            bottom: 0;
            width: 220px;
            background: #667eea;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 0 0 0;
            z-index: 100;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.04);
        }

        .sidebar-nav {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 30px;
            color: #fff;
            font-size: 1.1rem;
            font-weight: 500;
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: background 0.2s, border-color 0.2s;
        }

        .sidebar-link.active,
        .sidebar-link:hover {
            background: #5a6fd8;
            border-left: 4px solid #fb923c;
            color: #fff;
        }

        .sidebar-link i {
            font-size: 1.4rem;
        }

        .main-content {
            margin-left: 220px;
            padding: 40px 20px 20px 20px;
            min-height: 100vh;
            padding-top: 104px;
        }

        .admin-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .form-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .form-section {
            margin-bottom: 30px;
            border-bottom: 1px solid #e1e5e9;
            padding-bottom: 25px;
        }

        .form-section:last-child {
            border-bottom: none;
        }

        .form-section h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.3rem;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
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
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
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
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            width: 100%;
        }

        .submit-btn:hover {
            background: #5a6fd8;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px 10px;
                padding-top: 104px;
            }
            
            .sidebar {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="navbar-logo">AP4<span>Health</span></div>
        <div class="navbar-profile">
            <div class="admin-avatar"><i class="ri-admin-line"></i></div>
            <span class="admin-name">Admin</span>
            <button class="logout-btn" onclick="window.location.href='login.php'"><i class="ri-logout-box-r-line"></i>
                Logout</button>
        </div>
    </div>
    
    <div class="sidebar">
        <nav class="sidebar-nav">
            <a href="admin-dashboard.php" class="sidebar-link"><i class="ri-dashboard-line"></i>
                <span>Dashboard</span></a>
            <a href="add-doctor.php" class="sidebar-link active"><i class="ri-user-add-line"></i> <span>Add Doctor</span></a>
            <a href="#" class="sidebar-link"><i class="ri-calendar-check-line"></i> <span>Appointments</span></a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="admin-container">
            <div class="form-container">
                <h2 style="text-align: center; color: #667eea; margin-bottom: 30px;">Add New Doctor</h2>
                
                <form id="addDoctorForm" action="process/add_doctor.php" method="POST" enctype="multipart/form-data">
                    <div class="form-section">
                        <h3>Personal Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                            <div class="form-group">
                                <label for="specialization">Specialization</label>
                                <select id="specialization" name="specialization" required>
                                    <option value="">Select Specialization</option>
                                    <option value="Cardiology">Cardiology</option>
                                    <option value="Dermatology">Dermatology</option>
                                    <option value="Neurology">Neurology</option>
                                    <option value="Orthopedics">Orthopedics</option>
                                    <option value="Pediatrics">Pediatrics</option>
                                    <option value="Psychiatry">Psychiatry</option>
                                    <option value="Surgery">Surgery</option>
                                    <option value="Urology">Urology</option>
                                    <option value="Ophthalmology">Ophthalmology</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Professional Information</h3>
                        <div class="form-group">
                            <label for="qualification">Qualifications</label>
                            <input type="text" id="qualification" name="qualification" placeholder="e.g., MBBS, MD, etc." required>
                        </div>
                        <div class="form-group">
                            <label for="experience">Years of Experience</label>
                            <input type="number" id="experience" name="experience" min="0" max="50" required>
                        </div>
                        <div class="form-group">
                            <label for="bio">Bio/Description</label>
                            <textarea id="bio" name="bio" placeholder="Brief description about the doctor..."></textarea>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Profile Image</h3>
                        <div class="form-group">
                            <label for="profile_image">Upload Profile Image</label>
                            <input type="file" id="profile_image" name="profile_image" accept="image/*">
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">Add Doctor</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('addDoctorForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('process/add_doctor.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Doctor added successfully!');
                    window.location.href = 'admin-dashboard.php';
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while adding the doctor.');
            });
        });
    </script>
</body>

</html> 