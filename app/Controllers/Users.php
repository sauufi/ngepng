<?php

require_once '../app/Models/Users.php';

// Create an instance of your Users class
$user = new Users();

// Get the username from $_GET
if (isset($username)) {
    $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
    $perPage = 48; // Number of images per page

    // Get user details by username
    $userDetails = $user->getUserDetails($username);

    // Display user details
    if (!$userDetails) {
        header("Location: /");
        exit; // Ensure that no more output is sent
    }

    // Get total number of images associated with the user
    $totalImages = $user->getTotalImagesByUser($username);

    // Calculate total number of pages
    $totalPages = ceil($totalImages / $perPage);



    // Get images from the user with pagination
    $images = $user->getImagesByUser($username, $currentPage, $perPage);

} else {
    echo "Username not provided.";
}

// Close the database connection (if needed)
$user->close();

