<?php
session_start();

require '../app/Models/Search.php';
require '../app/Models/ImageTags.php';

// Instantiate the SearchModel class
$search = new Search();

$ImageTags = new ImageTags();
$ImageTagsList = $ImageTags->getImageTags();

// Get the keyword from search
if (isset($keyword)) {

   // Replace spaces with hyphens
   $keyword = str_replace('-', ' ', $keyword);
   $keyword = preg_replace('/[^a-zA-Z0-9\s]/', '', $keyword);
   $keyword = ucfirst($keyword);

   // Define the current page number and number of results per page for pagination
   $currentPage = 1; // Change as needed
   $perPage = 48; // Change as needed

   // Perform the search for images
   $images = $search->searchImages($keyword, $currentPage, $perPage);

   if($images["images"]) {
    $image_total = $images["totalRows"];
   }else{
    $image_total = 0;
   }

   if(!isset($_SESSION['tag'])) {
    $_SESSION['tag'] = strtolower($keyword);
    $search->incrementTagsView($keyword);
   }
   elseif($_SESSION['tag'] != $keyword) {
    $_SESSION['tag'] = $keyword;
    $search->incrementTagsView($keyword);
   }

} else {
    header("Location: /");
    exit; // Ensure that no more output is sent
}

// Close the mysqli connection
$search->close();
$ImageTags->close();

?>
