<?php
// Start session
session_start();

require '../app/Models/Register.php';

// Check if user is logged in
if (isset($_SESSION['user'])) {
    // Redirect to upload.html
    header("Location: /upload.html");
    exit; // Ensure that no more output is sent
}


$firstname = $_POST['firstname'] ?? null;
$lastname  = $_POST['lastname'] ?? null;
$username  = $_POST['username'] ?? null;
$email     = $_POST['email'] ?? null;
$password  = $_POST['password'] ?? null;
$repeat    = $_POST['repeat'] ?? null;

if (isset($_POST['submit'])) {
	// Usage
	$register = new Register();

	// Register a new user
	$response = $register->register($firstname, $lastname, $username, $email, $password, $repeat);

	if ($response["success"]) {
	  $message = '<div class="alert alert-success py-1 rounded-0" role="alert">'.$response["message"].'</div>';
	}
	else {
	  $e_firstname = $response["errors"]["firstname"] ?? null;
	  $e_lastname  = $response["errors"]["lastname"] ?? null;
	  $e_username  = $response["errors"]["username"] ?? null;
	  $e_email     = $response["errors"]["email"] ?? null;
	  $e_password  = $response["errors"]["password"] ?? null;
	  $e_repeat    = $response["errors"]["repeatPassword"] ?? null;

	  $firstname   = $response["formData"]["firstname"] ?? null;
	  $lastname    = $response["formData"]["lastname"] ?? null;
	  $username    = $response["formData"]["username"] ?? null;
	  $email       = $response["formData"]["email"] ?? null;
	  $password    = $response["formData"]["password"] ?? null;
	  $repeat      = $response["formData"]["repeatPassword"] ?? null;
	}

	// Don't forget to close the connection when done
	$register->close();

}