<?php
session_start();

require '../app/Models/MyImages.php';

if (isset($_SESSION['user'])) {
    // User is logged in
    $user = $_SESSION['user'];
    // Add your upload form or any other content here
} else {
    // User is not logged in, redirect to login page
    header("Location: /login.html");
    exit; // Ensure that no more output is sent
}

// Get user ID from session
$userId = $_SESSION['user']['user_id'];

$filters = isset($_GET['filters']) ? strval($_GET['filters']) : null;

// Create instance of the model
$myImages = new MyImages();

// Set current page and images per page
$currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 48; // Number of images per page

// Get total number of images for the current user
$totalImages = $myImages->getTotalImagesByUserId($userId, "all");
$totalImagesA = $myImages->getTotalImagesByUserId($userId, "approved");
$totalImagesP = $myImages->getTotalImagesByUserId($userId, "pending");
$totalImagesR = $myImages->getTotalImagesByUserId($userId, "rejected");

// Calculate total number of pages
$totalPages = ceil($totalImages / $perPage);

// Get images for the current user
$images = $myImages->getImagesByUserId($userId, $filters, $currentPage, $perPage);


// Don't forget to close the connection when done
$myImages->close();