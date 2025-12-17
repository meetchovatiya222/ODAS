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
    <title>Reminders - AP4Health</title>
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 20px;
        }
        .reminders-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .reminders-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .reminders-header h1 {
            color: #667eea;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .reminders-header p {
            color: #666;
            font-size: 1.1rem;
        }
        .reminder-list {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .reminder-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 0;
            border-bottom: 1px solid #e1e5e9;
        }
        .reminder-item:last-child {
            border-bottom: none;
        }
        .reminder-info {
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .reminder-icon {
            font-size: 2rem;
            color: #667eea;
        }
        .reminder-details {
            color: #333;
        }
        .reminder-details h3 {
            margin: 0 0 5px 0;
            font-size: 1.1rem;
        }
        .reminder-details p {
            margin: 0;
            color: #666;
            font-size: 0.95rem;
        }
        .reminder-time {
            color: #fb923c;
            font-weight: 600;
            font-size: 1rem;
        }
        .add-reminder-btn {
            background: #667eea;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 30px;
            display: block;
            width: 100%;
        }
        .add-reminder-btn:hover {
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
    <div class="reminders-container">
        <div class="reminders-header">
            <h1>Reminders</h1>
            <p>Never miss an appointment with our automated reminders</p>
        </div>
        <div class="reminder-list" id="reminderList">
            <!-- Reminders will be loaded dynamically -->
        </div>
        <button class="add-reminder-btn" onclick="alert('Feature coming soon!')">Add New Reminder</button>
    </div>
    <script>
        // Example reminders (in a real app, fetch from server)
        const reminders = [
            {
                icon: 'ri-notification-4-line',
                title: 'Appointment Reminder',
                details: 'You have an appointment with Dr. Krishna tomorrow.',
                time: '24 hours before'
            },
            {
                icon: 'ri-notification-4-line',
                title: 'Appointment Reminder',
                details: 'You have an appointment with Dr. Jay on Friday.',
                time: '24 hours before'
            }
        ];
        function loadReminders() {
            const list = document.getElementById('reminderList');
            list.innerHTML = '';
            reminders.forEach(reminder => {
                const item = document.createElement('div');
                item.className = 'reminder-item';
                item.innerHTML = `
                    <div class="reminder-info">
                        <span class="reminder-icon"><i class="${reminder.icon}"></i></span>
                        <div class="reminder-details">
                            <h3>${reminder.title}</h3>
                            <p>${reminder.details}</p>
                        </div>
                    </div>
                    <div class="reminder-time">${reminder.time}</div>
                `;
                list.appendChild(item);
            });
        }
        document.addEventListener('DOMContentLoaded', loadReminders);
    </script>
</body>
</html> 