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
    <title>Security - AP4Health</title>
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 20px;
        }
        
        .security-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .security-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .security-header h1 {
            color: #667eea;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .security-header p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .security-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .security-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .security-card:hover {
            transform: translateY(-5px);
        }
        
        .security-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .security-card h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        
        .security-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 0;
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
    
    <div class="security-container">
        <div class="security-header">
            <h1>Security Measures</h1>
            <p>Your data security is our top priority</p>
        </div>
        
        <div class="security-grid">
            <div class="security-card">
                <div class="security-icon">
                    <i class="ri-lock-password-line"></i>
                </div>
                <h3>Data Encryption</h3>
                <p>All sensitive data is encrypted using industry-standard SSL/TLS protocols. Your personal and medical information is protected with 256-bit encryption both in transit and at rest.</p>
            </div>
            
            <div class="security-card">
                <div class="security-icon">
                    <i class="ri-shield-check-line"></i>
                </div>
                <h3>HIPAA Compliance</h3>
                <p>Our platform adheres to HIPAA (Health Insurance Portability and Accountability Act) standards to ensure the privacy and security of your health information.</p>
            </div>
            
            <div class="security-card">
                <div class="security-icon">
                    <i class="ri-user-settings-line"></i>
                </div>
                <h3>Access Control</h3>
                <p>Multi-factor authentication and role-based access controls ensure that only authorized personnel can access your medical records and personal information.</p>
            </div>
            
            <div class="security-card">
                <div class="security-icon">
                    <i class="ri-database-2-line"></i>
                </div>
                <h3>Secure Storage</h3>
                <p>Your data is stored in secure, redundant data centers with regular backups and disaster recovery procedures in place.</p>
            </div>
            
            <div class="security-card">
                <div class="security-icon">
                    <i class="ri-eye-off-line"></i>
                </div>
                <h3>Privacy Protection</h3>
                <p>We never share your personal or medical information with third parties without your explicit consent, except as required by law.</p>
            </div>
            
            <div class="security-card">
                <div class="security-icon">
                    <i class="ri-notification-4-line"></i>
                </div>
                <h3>Security Monitoring</h3>
                <p>24/7 security monitoring and threat detection systems protect against unauthorized access and potential security breaches.</p>
            </div>
        </div>
    </div>
</body>
</html> 