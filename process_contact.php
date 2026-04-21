<?php
// process_contact.php

// Database configuration
$servername = "localhost"; // usually localhost
$username = "root"; // default MySQL username
$password = ""; // default MySQL password
$dbname = "contact_db"; // the name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO contact_form (name, contact_number, email, contact_method) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $contact_number, $email, $contact_method);

// Set parameters and execute
$name = $_POST['name'];
$contact_number = $_POST['contact_number'];
$email = $_POST['email'];
$contact_method = $_POST['contact_method'];

if ($stmt->execute()) {
     header("Location: index.html"); // Redirect to index.html after successful submission
    exit();
    // echo "New record created successfully";
} else {
    echo "Error: " . $stmt->error;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
