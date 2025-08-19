<?php
session_start();

require_once '../app/Models/Preview.php';

$preview = new Preview();

// Get the slug from $_GET
if (isset($slug)) {

    // Get single image by slug
    $image = $preview->getSingleImage($slug);
    $similarImages = $preview->getSimilarImages($image['image_id']);
        
    if(!isset($_SESSION['not_unique'])) {
        $_SESSION['not_unique'] = $image['image_id'];
        $preview->incrementImageView($image['image_id']);
    }
    elseif($_SESSION['not_unique'] != $image['image_id']) {
        $_SESSION['not_unique'] = $image['image_id'];
        $preview->incrementImageView($image['image_id']);
    }

} else {
    echo "Slug not provided.";
}

// Close the database connection (if needed)
$preview->close();

?>
