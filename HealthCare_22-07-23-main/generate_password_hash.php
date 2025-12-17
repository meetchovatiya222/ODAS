<?php
// Generate password hash for admin@123
$password = 'admin@123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
echo "Password: " . $password . "\n";
echo "Hashed: " . $hashed_password . "\n";
                       