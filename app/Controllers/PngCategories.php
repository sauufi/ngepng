<?php

require '../app/Models/PngImages.php';

// Create an instance of your ImageDatabase class
$png = new PngImages();

// Set current page and images per page
$currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 48; // Number of images per page

// Get latest images
$images= $png->getCategoriesImages($currentPage, $perPage);
asort($images);

// Calculate total number of pages
$totalPages = ceil($images['total_images'] / $perPage);
unset($images['total_images']);

// Close the database connection (if needed)
$png->close();