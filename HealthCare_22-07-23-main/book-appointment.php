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
    <title>Book Appointment - AP4Health</title>
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
        }
        .booking-form {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .booking-form h2 {
            color: #2d87bb;
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
        }
        .form-group {
            margin-bottom: 25px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1e293b;
        }
        .form-group select, .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
            background-color: #f8fafc;
            transition: border-color 0.3s ease;
        }
        .form-group select:focus, .form-group input:focus {
            outline: none;
            border-color: #2d87bb;
            box-shadow: 0 0 0 2px rgba(45, 135, 187, 0.1);
        }
        .submit-btn {
            background: #2d87bb;
            color: white;
            padding: 14px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .submit-btn:hover {
            background: #1f6b94;
        }
        .appointment-summary {
            display: none;
            margin-top: 20px;
            padding: 20px;
            background: #f0f9ff;
            border-radius: 8px;
        }
        .appointment-summary.active {
            display: block;
        }
        .summary-item {
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
        }
        .summary-item span:first-child {
            font-weight: 600;
            color: #1e293b;
        }
        .summary-item span:last-child {
            color: #2d87bb;
        }
        .payment-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }
        .payment-section h3 {
            color: #2d87bb;
            margin-bottom: 15px;
        }
        .payment-amount {
            font-size: 24px;
            font-weight: 600;
            color: #2d87bb;
            text-align: center;
            margin: 20px 0;
        }
        .reminder-options {
            margin-top: 20px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 8px;
        }
        .reminder-options h4 {
            margin-bottom: 10px;
            color: #1e293b;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="booking-form">
        <h2>Book Your Appointment</h2>
        <form id="appointmentForm">
            <div class="form-group">
                <label for="doctor">Select Doctor</label>
                <select id="doctor" name="doctor" required>
                    <option value="">Choose a doctor</option>
                    <option value="Dr. Krishna">Dr. Krishna - Surgeon</option>
                    <option value="Dr. Krushil">Dr. Krushil - Ophthalmology</option>
                    <option value="Dr. Devarsh">Dr. Devarsh - Urology</option>
                    <option value="Dr. Jay">Dr. Jay - Psychiatrist</option>
                    <option value="Dr. Meera">Dr. Meera - Dermatologist</option>
                    <option value="Dr. Yogesh">Dr. Yogesh - Dermatology</option>
                </select>
            </div>

            <div class="form-group">
                <label for="date">Select Date</label>
                <input type="date" id="date" name="date" required>
            </div>

            <div class="form-group">
                <label for="time">Select Time Slot</label>
                <select id="time" name="time" required>
                    <option value="">Choose a time slot</option>
                    <option value="09:00">09:00 AM</option>
                    <option value="10:00">10:00 AM</option>
                    <option value="11:00">11:00 AM</option>
                    <option value="12:00">12:00 PM</option>
                    <option value="14:00">02:00 PM</option>
                    <option value="15:00">03:00 PM</option>
                    <option value="16:00">04:00 PM</option>
                    <option value="17:00">05:00 PM</option>
                </select>
            </div>

            <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="email">Your Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required>
            </div>

            <div class="reminder-options">
                <h4>Appointment Reminders</h4>
                <div class="checkbox-group">
                    <input type="checkbox" id="emailReminder" name="emailReminder" checked>
                    <label for="emailReminder">Email Reminder</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="smsReminder" name="smsReminder" checked>
                    <label for="smsReminder">SMS Reminder</label>
                </div>
            </div>

            <div class="appointment-summary" id="appointmentSummary">
                <h3>Appointment Summary</h3>
                <div class="summary-item">
                    <span>Doctor:</span>
                    <span id="summaryDoctor"></span>
                </div>
                <div class="summary-item">
                    <span>Date:</span>
                    <span id="summaryDate"></span>
                </div>
                <div class="summary-item">
                    <span>Time:</span>
                    <span id="summaryTime"></span>
                </div>
                <div class="summary-item">
                    <span>Name:</span>
                    <span id="summaryName"></span>
                </div>
            </div>

            <div class="payment-section">
                <h3>Payment Details</h3>
                <div class="payment-amount">
                    Consultation Fee: ₹500
                </div>
                <button type="button" class="submit-btn" id="proceedToPayment">Proceed to Payment</button>
            </div>
        </form>
    </div>

    <script>
        const form = document.getElementById('appointmentForm');
        const summary = document.getElementById('appointmentSummary');
        const proceedToPayment = document.getElementById('proceedToPayment');

        // Update summary when form fields change
        const updateSummary = () => {
            const doctor = document.getElementById('doctor').value;
            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;
            const name = document.getElementById('name').value;

            if (doctor && date && time && name) {
                document.getElementById('summaryDoctor').textContent = doctor;
                document.getElementById('summaryDate').textContent = date;
                document.getElementById('summaryTime').textContent = time;
                document.getElementById('summaryName').textContent = name;
                summary.classList.add('active');
            } else {
                summary.classList.remove('active');
            }
        };

        // Add event listeners to form fields
        ['doctor', 'date', 'time', 'name'].forEach(field => {
            document.getElementById(field).addEventListener('change', updateSummary);
        });

        // Handle form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            updateSummary();
        });

        // Handle payment button click
        proceedToPayment.addEventListener('click', function() {
            // Store appointment details in localStorage
            const appointmentDetails = {
                doctor: document.getElementById('doctor').value,
                date: document.getElementById('date').value,
                time: document.getElementById('time').value,
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                emailReminder: document.getElementById('emailReminder').checked,
                smsReminder: document.getElementById('smsReminder').checked
            };
            localStorage.setItem('appointmentDetails', JSON.stringify(appointmentDetails));
            
            // Redirect to payment page
            window.location.href = 'payment.php';
        });
    </script>
</body>
</html> 