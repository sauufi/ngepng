<?php
// Start session
session_start();

require '../app/Models/Login.php';

// Check if user is logged in
if (isset($_SESSION['user'])) {
    // Redirect to upload.html
    header("Location: /upload.html");
    exit; // Ensure that no more output is sent
}

$usernameOrEmail  = $_POST['username'] ?? null;
$password  = $_POST['password'] ?? null;

if (isset($_POST['submit'])) {

	// Usage
	$login = new Login();

	// Login an existing user and store the response
	$response = $login->login($usernameOrEmail, $password);

	// Output the response
	if ($response["success"] == false) {
	  $e_username  = $response["errors"]["usernameOrEmail"] ?? null;
	  $e_password  = $response["errors"]["password"] ?? null;
	  $username    = $response["formData"]["usernameOrEmail"] ?? null;
	}

	// Don't forget to close the connection when done
	$login->close();

}