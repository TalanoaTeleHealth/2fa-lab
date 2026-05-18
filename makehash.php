<?php
// Simple password hash generator
$password = 'abc123';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Password: " . $password . "<br>";
echo "Hash: " . $hash . "<br>";
echo "<hr>";
echo "Copy this entire line into phpMyAdmin:<br>";
echo "INSERT INTO users (username, email, password) VALUES ('student', 'academic.surajswamy@gmail.com', '" . $hash . "');";
?>