<?php
// Database configuration
$servername = "localhost";
$username = "root";    // replace with your DB username
$password = "";    // replace with your DB password
$dbname = "kalai";// replace with your DB name

// Create connection
$conn = new mysqli($servername, $username, "", $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data safely
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$amount = (int)$_POST['amount']; // cast to integer
$message = $conn->real_escape_string($_POST['message']);

// Validate minimum donation
if ($amount < 50) {
    echo "Donation must be at least ₹50.";
    exit;
}

// Insert into database
$sql = "INSERT INTO donation (name, email, amount, message) 
        VALUES ('$name', '$email', '$amount', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "Thank you for your donation, $name!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
