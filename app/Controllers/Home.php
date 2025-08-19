<?php

require '../app/Models/Home.php';
require '../app/Models/TrendingImages.php';
require '../app/Models/ImageTags.php';

// Create an instance of your ImageDatabase class
$Home = new Home();

// Get latest images
$latestImages = $Home->getLatestImages();

// Create an instance of the TrendingImages class
$trendingImages = new TrendingImages();

// Call the getTrendingImages method to fetch the trending images
$trendingImagesList = $trendingImages->getTrendingImages();

$ImageTags = new ImageTags();
$ImageTagsList = $ImageTags->getImageTags();

// Close the database connection (if needed)
$Home->close();
$trendingImages->close();
$ImageTags->close();

?>
