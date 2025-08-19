<?php
session_start();

require_once '../app/Models/Upload.php';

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

// Check if form is submitted

    // Validate input fields
    $title   = $_POST["title"] ?? "";
    $license = empty($_POST["license"]) ? "Personal use" : $_POST["license"];
    $file    = $_FILES["files"] ?? null;
    $tags    = $_POST["tags"] ?? "";

    $upload = new Upload();

    if(isset($file)){
        foreach($file['tmp_name'] as $key => $tmpName ){

            // Extract file details for the current iteration and merge into an array
            $currentFile = array(
                'name' => $file['name'][$key],
                'size' => $file['size'][$key],
                'type' => $file['type'][$key],
                'error' => $file['error'][$key],
                'tmp_name' => $file['tmp_name'][$key]
            );
            // Call the model function to handle the upload
            $uploadResponse = $upload->uploadImage($title, $license, $currentFile, $tags);
        }

        // Check the response from uploadImage method
        if ($uploadResponse['success']) {
            $message = "<div class=\"alert alert-success py-1\" role=\"alert\">{$uploadResponse['message']}</div>";
        } else {
            $message = "<div class=\"alert alert-danger py-1\" role=\"alert\">{$uploadResponse['message']}</div>";
        }
    }

    // Don't forget to close the connection when done
    $upload->close();
