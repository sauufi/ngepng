<?php
session_start();

require_once '../app/Models/Upload.php';

if (isset($_SESSION['user'])) {
    // User is logged in
    $user = $_SESSION['user'];

    if($_SESSION['user']['user_id'] != 1){  
        $required_field = "required";
    }else{
        $required_field = "";
    }

    // Add your upload form or any other content here
} else {
    // User is not logged in, redirect to login page
    header("Location: /login.html");
    exit; // Ensure that no more output is sent
}

// Check if form is submitted
if (isset($_POST['submit'])) {

    // Validate input fields
    $title   = $_POST["title"] ?? "";
    $license = empty($_POST["license"]) ? "Personal use" : $_POST["license"];
    $file    = $_FILES["image"] ?? null;
    $tags    = $_POST["tags"] ?? "";

    $upload = new Upload();

    // Call the model function to handle the upload
    $uploadResponse = $upload->uploadImage($title, $license, $file, $tags);
    
    // Check the response from uploadImage method
    if ($uploadResponse['success']) {
        $message = "<div class=\"alert alert-success py-1\" role=\"alert\">{$uploadResponse['message']}</div>";
    } else {
        $message = "<div class=\"alert alert-danger py-1\" role=\"alert\">{$uploadResponse['message']}</div>";
    }

    // Don't forget to close the connection when done
    $upload->close();
}