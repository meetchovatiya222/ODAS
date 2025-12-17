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
    <title>Payment - AP4Health</title>
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 20px;
        }
        
        .payment-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .payment-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .payment-header h1 {
            color: #667eea;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .payment-header p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .payment-form {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .appointment-summary {
            background: #f0f9ff;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }
        
        .summary-title {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            color: #666;
        }
        
        .summary-item:last-child {
            margin-bottom: 0;
            font-weight: 600;
            color: #333;
            border-top: 1px solid #e1e5e9;
            padding-top: 10px;
        }
        
        .payment-methods {
            margin-bottom: 30px;
        }
        
        .payment-methods h3 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .payment-option {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: border-color 0.3s ease;
        }
        
        .payment-option:hover {
            border-color: #667eea;
        }
        
        .payment-option.selected {
            border-color: #667eea;
            background: #f0f9ff;
        }
        
        .payment-option input[type="radio"] {
            margin-right: 15px;
            accent-color: #667eea;
        }
        
        .payment-option-icon {
            font-size: 1.5rem;
            margin-right: 15px;
            color: #667eea;
        }
        
        .payment-option-text {
            flex: 1;
        }
        
        .payment-option-text h4 {
            margin: 0 0 5px 0;
            color: #333;
        }
        
        .payment-option-text p {
            margin: 0;
            color: #666;
            font-size: 0.9rem;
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
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .pay-btn {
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
        
        .pay-btn:hover {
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
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <a href="book-appointment.php" class="back-btn">← Back to Booking</a>
    
    <div class="payment-container">
        <div class="payment-header">
            <h1>Payment</h1>
            <p>Complete your appointment booking</p>
        </div>
        
        <div class="payment-form">
            <div class="appointment-summary">
                <div class="summary-title">Appointment Summary</div>
                <div class="summary-item">
                    <span>Doctor:</span>
                    <span id="summary-doctor">Loading...</span>
                </div>
                <div class="summary-item">
                    <span>Date:</span>
                    <span id="summary-date">Loading...</span>
                </div>
                <div class="summary-item">
                    <span>Time:</span>
                    <span id="summary-time">Loading...</span>
                </div>
                <div class="summary-item">
                    <span>Patient:</span>
                    <span id="summary-patient">Loading...</span>
                </div>
                <div class="summary-item">
                    <span>Total Amount:</span>
                    <span>₹500</span>
                </div>
            </div>
            
            <div class="payment-methods">
                <h3>Select Payment Method</h3>
                <div class="payment-option" onclick="selectPayment('card')">
                    <input type="radio" name="payment_method" value="card" id="card">
                    <div class="payment-option-icon"><i class="ri-bank-card-line"></i></div>
                    <div class="payment-option-text">
                        <h4>Credit/Debit Card</h4>
                        <p>Pay securely with your card</p>
                    </div>
                </div>
                
                <div class="payment-option" onclick="selectPayment('upi')">
                    <input type="radio" name="payment_method" value="upi" id="upi">
                    <div class="payment-option-icon"><i class="ri-smartphone-line"></i></div>
                    <div class="payment-option-text">
                        <h4>UPI Payment</h4>
                        <p>Pay using UPI apps</p>
                    </div>
                </div>
                
                <div class="payment-option" onclick="selectPayment('netbanking')">
                    <input type="radio" name="payment_method" value="netbanking" id="netbanking">
                    <div class="payment-option-icon"><i class="ri-bank-line"></i></div>
                    <div class="payment-option-text">
                        <h4>Net Banking</h4>
                        <p>Pay using your bank account</p>
                    </div>
                </div>
            </div>
            
            <form id="paymentForm">
                <div class="form-group">
                    <label for="card_number">Card Number</label>
                    <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="expiry">Expiry Date</label>
                        <input type="text" id="expiry" name="expiry" placeholder="MM/YY" maxlength="5">
                    </div>
                    <div class="form-group">
                        <label for="cvv">CVV</label>
                        <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="4">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="card_holder">Card Holder Name</label>
                    <input type="text" id="card_holder" name="card_holder" placeholder="Enter card holder name">
                </div>
                
                <button type="submit" class="pay-btn">Pay ₹500</button>
            </form>
        </div>
    </div>

    <script>
        // Load appointment details from localStorage
        function loadAppointmentDetails() {
            const appointmentDetails = localStorage.getItem('appointmentDetails');
            if (appointmentDetails) {
                const details = JSON.parse(appointmentDetails);
                document.getElementById('summary-doctor').textContent = details.doctor;
                document.getElementById('summary-date').textContent = details.date;
                document.getElementById('summary-time').textContent = details.time;
                document.getElementById('summary-patient').textContent = details.name;
            }
        }
        
        // Select payment method
        function selectPayment(method) {
            // Remove selected class from all options
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            event.currentTarget.classList.add('selected');
            
            // Check the radio button
            document.getElementById(method).checked = true;
        }
        
        // Handle form submission
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            if (!paymentMethod) {
                alert('Please select a payment method');
                return;
            }
            
            // Simulate payment processing
            const payBtn = document.querySelector('.pay-btn');
            payBtn.textContent = 'Processing...';
            payBtn.disabled = true;
            
            setTimeout(() => {
                alert('Payment successful! Your appointment has been confirmed.');
                localStorage.removeItem('appointmentDetails');
                window.location.href = 'index.php';
            }, 2000);
        });
        
        // Format card number
        document.getElementById('card_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            value = value.replace(/\D/g, '');
            value = value.replace(/(\d{4})/g, '$1 ').trim();
            e.target.value = value;
        });
        
        // Format expiry date
        document.getElementById('expiry').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });
        
        // Load appointment details when page loads
        document.addEventListener('DOMContentLoaded', loadAppointmentDetails);
    </script>
</body>
</html> 