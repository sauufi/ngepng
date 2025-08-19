<?php
session_start();

require '../app/Models/Admin.php';

if (isset($_SESSION['user'])) {
    // User is logged in
    $user = $_SESSION['user'];

    if($_SESSION['user']['user_id'] != 1){  
        // Redirect to upload.html
        header("Location: /404");
        exit; // Ensure that no more output is sent
    }

    // Add your upload form or any other content here
} else {
    // User is not logged in, redirect to login page
    header("Location: /login.html");
    exit; // Ensure that no more output is sent
}

// Get user ID from session
$userId = $_SESSION['user']['user_id'];

$filters = isset($_GET['filters']) ? strval($_GET['filters']) : null;
$username = isset($_GET['username']) ? strval($_GET['username']) : null;


// Create instance of the model
$myImages = new MyImages();

$users = $myImages->getAllUsernames($filters);

if ($username !== null && $username !== "") {
    $usernameExists = $myImages->usernameExists($username);
    if(!$usernameExists){
       header("Location: admin.html");
    }
}

// Get total number of images for the current user
$totalImages  = $myImages->getTotalImages("all", $username);
$totalImagesA = $myImages->getTotalImages("approved", $username);
$totalImagesP = $myImages->getTotalImages("pending", $username);
$totalImagesR = $myImages->getTotalImages("rejected", $username);

$currentUsername = isset($username) ? "&username=$username" : "";
$currentFilters = isset($filters) ? "&filters=$filters" : "";
$currentPage    = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage        = 48; // Number of images per page

// Calculate total number of pages
$totalPages = ceil($totalImages / $perPage);

// Get images for the current user
$images = $myImages->getAllImages($filters, $username, $currentPage, $perPage);

// Check if the image ID and status are provided in the URL
if(isset($_GET['image_id']) && isset($_GET['status'])) {
    // Sanitize the input to prevent SQL injection
    $image_id = intval($_GET['image_id']);
    $status = intval($_GET['status']); // Assuming status is either 0 or 1

    // Update the status of the image in the database using the ImageModel
    $result = $myImages->updateImageStatus($image_id, $status);

    if ($result) {
        header("Location: admin.html?page={$currentPage}{$currentFilters}{$currentUsername}");
    } else {
        header("Location: admin.html?page={$currentPage}{$currentFilters}{$currentUsername}");
    }
}

// Don't forget to close the connection when done
$myImages->close();