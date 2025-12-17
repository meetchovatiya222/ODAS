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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <title>Admin Dashboard - AP4Health</title>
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

        .sidebar .sidebar-logo {
            display: none;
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

        .sidebar-logout {
            margin-top: auto;
            width: 100%;
        }

        .sidebar-link.logout {
            color: #fff;
            background: #fb923c;
            border-left: 4px solid #fff;
        }

        .sidebar-link.logout:hover {
            background: #e07c1b;
        }

        .main-content {
            margin-left: 220px;
            padding: 40px 20px 20px 20px;
            min-height: 100vh;
            padding-top: 104px;
        }

        .dashboard-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .dashboard-header h1 {
            font-size: 2.5rem;
            color: #667eea;
        }

        .dashboard-boxes {
            display: flex;
            gap: 30px;
            justify-content: center;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .dashboard-box {
            flex: 1 1 220px;
            background: #fff;
            border-radius: 16px;
            padding: 32px 24px;
            text-align: center;
            box-shadow: 0 2px 16px rgba(102, 126, 234, 0.08);
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: box-shadow 0.2s;
            position: relative;
        }

        .dashboard-box .icon {
            font-size: 2.8rem;
            margin-bottom: 18px;
            border-radius: 50%;
            padding: 18px;
            color: #fff;
            margin-top: -48px;
            margin-bottom: 10px;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.10);
        }

        .dashboard-box.users .icon {
            background: #12ac8e;
        }

        .dashboard-box.doctors .icon {
            background: #fb923c;
        }

        .dashboard-box.appointments .icon {
            background: #667eea;
        }

        .dashboard-box.pending .icon {
            background: #fbbf24;
            color: #fff;
        }

        .dashboard-box .label {
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .dashboard-box .count {
            font-size: 2.3rem;
            color: #667eea;
            font-weight: 700;
        }

        .add-doctor-btn {
            display: inline-block;
            background: #667eea;
            color: #fff;
            padding: 15px 35px;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }

        .add-doctor-btn:hover {
            background: #5a6fd8;
        }

        @media (max-width: 1200px) {
            .dashboard-container {
                max-width: 100%;
            }
        }

        @media (max-width: 900px) {
            .navbar {
                padding: 0 12px;
            }

            .sidebar {
                width: 60px;
                padding: 20px 0 0 0;
            }

            .sidebar .sidebar-logo {
                font-size: 1.2rem;
                margin-bottom: 20px;
            }

            .sidebar-link {
                padding: 12px 10px;
                font-size: 1rem;
                gap: 0;
                justify-content: center;
            }

            .sidebar-link span {
                display: none;
            }

            .main-content {
                margin-left: 60px;
                padding: 20px 8px 8px 8px;
                padding-top: 104px;
            }

            .dashboard-boxes {
                flex-direction: column;
                gap: 20px;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                height: auto;
                padding: 8px 4px;
            }

            .sidebar {
                position: static;
                width: 100vw;
                height: auto;
                flex-direction: row;
                justify-content: space-around;
                box-shadow: none;
                padding: 0;
                top: 64px;
            }

            .sidebar .sidebar-logo {
                display: none;
            }

            .sidebar-nav {
                flex-direction: row;
                gap: 0;
                width: 100%;
            }

            .sidebar-link {
                border-left: none;
                border-bottom: 4px solid transparent;
                padding: 10px 0;
            }

            .sidebar-link.active,
            .sidebar-link:hover {
                border-bottom: 4px solid #fb923c;
                background: #5a6fd8;
            }

            .main-content {
                margin-left: 0;
                padding: 70px 4px 4px 4px;
                padding-top: 104px;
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
            <a href="admin-dashboard.php" class="sidebar-link active"><i class="ri-dashboard-line"></i>
                <span>Dashboard</span></a>
            <a href="add-doctor.php" class="sidebar-link"><i class="ri-user-add-line"></i> <span>Add Doctor</span></a>
            <a href="#" class="sidebar-link"><i class="ri-calendar-check-line"></i> <span>Appointments</span></a>
        </nav>
    </div>
    <div class="main-content">
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h1><i class="ri-dashboard-line"></i> Admin Dashboard</h1>
                <p>Overview of your healthcare platform</p>
            </div>
            <div class="dashboard-boxes">
                <div class="dashboard-box users">
                    <div class="icon"><i class="ri-user-3-line"></i></div>
                    <div class="label">Total Users</div>
                    <div class="count" id="total-users">0</div>
                </div>
                <div class="dashboard-box doctors">
                    <div class="icon"><i class="ri-stethoscope-line"></i></div>
                    <div class="label">Total Doctors</div>
                    <div class="count" id="total-doctors">0</div>
                </div>
                <div class="dashboard-box appointments">
                    <div class="icon"><i class="ri-calendar-check-line"></i></div>
                    <div class="label">Total Appointments</div>
                    <div class="count" id="total-appointments">0</div>
                </div>
                <div class="dashboard-box pending">
                    <div class="icon"><i class="ri-time-line"></i></div>
                    <div class="label">Pending Appointments</div>
                    <div class="count" id="pending-appointments">0</div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function loadStats() {
            fetch('process/admin_stats.php')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('total-users').textContent = data.total_users;
                        document.getElementById('total-doctors').textContent = data.total_doctors;
                        document.getElementById('total-appointments').textContent = data.total_appointments;
                        document.getElementById('pending-appointments').textContent = data.pending_appointments || 0;
                    }
                });
        }
        document.addEventListener('DOMContentLoaded', loadStats);
    </script>
</body>

</html> 