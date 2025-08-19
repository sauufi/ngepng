<?php

class Upload extends Database {

    public function uploadImage($title, $license, $file, $tags) {

        $response = [];

        $excludeWords = ['png', 'hd', 'image', 'isolated', 'photos', 'photo', 'pic', 'download', 'of', 'and', 'or', 'if', 'to', 'an', 'with', 'is', 'for', 'in', 'at', 'on', '', ' ', 0, 1, 2, 3, 4, 5, 6, 7, 8, 9];

        if($_SESSION['user']['user_id'] == 1){
          $status = 1;         
          if (empty($title)) {
            $title = pathinfo($file["name"], PATHINFO_FILENAME); 
            if(strpos($title, ' ') == false){
             $title = str_replace('-', ' ', $title);
            }
          }
        }else{
          $status = 0; 
        }

        // Filter out non-alphanumeric characters from $title
        $title = preg_replace('/[^a-zA-Z0-9\s\'.,-]/', '', $title);

        // Filter out non-alphanumeric characters from $license
        $license = preg_replace('/[^a-zA-Z0-9\s]/', '', $license);

        // Filter out non-alphanumeric characters from $tags, allowing commas
        $tags = preg_replace('/[^a-zA-Z0-9,\s]/', '', $tags);

        if (empty($tags)) {
            if(strpos($title, ', ') !== false){
                $tags = explode(', ', $title);
            }else{
                $tags = explode(' ', $title);
            }  
        }else{
            $tags = explode(',', $tags); // Split input string into array of tags
        }

        $title = ucfirst($title);
        $tags = array_map('strtolower', $tags);

        // Function to filter out tags that contain only numbers
        $tags = array_filter($tags, function($tag) {
            // Matches strings with only numbers but within the range of 1975 to 2030
            return !preg_match('/^\d+$/', $tag) || (intval($tag) >= 1000 && intval($tag) <= 2900);
        });

        // Validate input fields
        if (empty($title) || empty($license) || empty($tags)) {
            $response['success'] = false;
            $response['message'] = "Please fill out all required fields.";
            return $response;
        }

        $checkTitle = trim($title);
        $checkWords = preg_split('/\s+/', $checkTitle, -1, PREG_SPLIT_NO_EMPTY);
        if (count($checkWords) < 3) {
            $response['success'] = false;
            $response['message'] = "Title must contain at least 3 words.";
            return $response;
        }

        // Validate input fields
        if ($file["error"] !== UPLOAD_ERR_OK) {

            $response['success'] = false;
            if ($file['error'] === UPLOAD_ERR_INI_SIZE) {
             $response['message'] = "PNG image size is not more than 10 M";
            }
            else{
             $response['message'] = "PNG image can't be uploaded";
            }
            return $response;
        }

        $image_info = getimagesize($file['tmp_name']);
        //var_dump($image_info);exit();
        $width = $image_info[0];
        $height = $image_info[1];
        
        if ($width <= 500 || $height <= 500) {
            $response['success'] = false;
            $response['message'] = "PNG mage size should be at least 500x500 pixels.";
            return $response;
        }

        // Check if the uploaded file is a PNG image
        $fileType = exif_imagetype($file["tmp_name"]);
        if ($fileType !== IMAGETYPE_PNG) {
            $response['success'] = false;
            $response['message'] = "Only PNG images are allowed";
            return $response;
        }

        // Generate folder name based on current date (YYYYMMDD format)
        $uploadDir = "uploads/" . date("Ymd") . "/";
        // Create the folder if it doesn't exist
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true); // Recursive directory creation
        }

        // Generate unique filename
        $filename = uniqid() . ".png"; // Unique filename
        $image    = date("Ymd") . "/" . $filename;

        // Move uploaded file to the server
        if (!move_uploaded_file($file["tmp_name"], $uploadDir . $filename)) {
            $response['success'] = false;
            $response['message'] = "Failed to move uploaded file";
            return $response;
        }

        $resizedFile = $this->resizePNG($uploadDir . $filename);

        // Get the file size in bytes
        $fileSizeBytes = filesize($uploadDir . $filename);
        $fileSizeFormatted = $this->formatBytes($fileSizeBytes);

        // Get the image resolution
        $imageSize = getimagesize($uploadDir . $filename);
        $width = $imageSize[0]; // Width of the image in pixels
        $height = $imageSize[1]; // Height of the image in pixels

        // Insert data into images table
        $userId = $_SESSION['user']['user_id'];

        // Generate slug from title
        $slug = $this->generateSlug($title);

        // Generates a random string for slug
        $randomString = $this->generateRandomString(6); 
        $slug = $slug.'-'.$randomString;

        $title = $this->real_escape_string($title);
        $slug = $this->real_escape_string($slug);
        $image = $this->real_escape_string($image);
        $license = $this->real_escape_string($license);
        $size = $this->real_escape_string($fileSizeFormatted);
        $resolution = $this->real_escape_string($width . '*' . $height);

        $query = "INSERT INTO images (title, slug, image, license, size, resolution, status) VALUES ('$title', '$slug', '$image', '$license', '$size', '$resolution', $status)";

        if ($this->query($query) === TRUE) {
            // Get the ID of the inserted image
            $imageId = $this->getLastInsertedId();

            // Insert tags into the tags table if they don't exist
            foreach ($tags as $tag) {
                $tag = $this->real_escape_string($tag);

                // Check if the tag is not in the exclude list
                //if (!in_array(strtolower($tag), $excludeWords)) {
                    $tagQuery = "INSERT IGNORE INTO tags (tag) VALUES ('$tag')";
                    $this->query($tagQuery);
                //}
            }

            // Associate the image with its tags in the images_tags table
            foreach ($tags as $tag) {
                $tag = $this->real_escape_string($tag);
                
                // Check if the tag is not in the exclude list
                if (!in_array(strtolower($tag), $excludeWords)) {
                    // Get the ID of the tag
                    $tagIdQuery = "SELECT tag_id FROM tags WHERE tag = '$tag'";
                    $tagIdResult = $this->query($tagIdQuery);
                    $tagIdRow = $tagIdResult->fetch_assoc();
                    $tagId = $tagIdRow['tag_id'];

                    // Insert the relationship into the images_tags table
                    $imageTagQuery = "INSERT INTO images_tags (image_id, tag_id) VALUES ('$imageId', '$tagId')";
                    $this->query($imageTagQuery);
                }
            }

            // Insert data into images_role table to establish the relationship
            $roleQuery = "INSERT INTO images_role (image_id, user_id) VALUES ('$imageId', '$userId')";

            if ($this->query($roleQuery) === TRUE) {

                $imageCount = "INSERT INTO images_count (image_id) VALUES ('$imageId')";
                $this->query($imageCount);

                $response['success'] = true;
                $response['message'] = "Upload Successful. Your file is currently in queue for review.";
                return $response;
                
            } else {
                $response['success'] = false;
                $response['message'] = "Failed to establish image-user relationship";
                return $response;
            }
        } else {
            $response['success'] = false;
            $response['message'] = "Failed to insert image data into database";
            return $response;
        }
    }

    // Generate slug from title
    private function generateSlug($title) {
        // Convert title to lowercase
        $slug = strtolower($title);

        // Replace spaces with hyphens
        $slug = str_replace(' ', '-', $slug);

        // Remove special characters
        $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);

        // Remove duplicate hyphens
        $slug = preg_replace('/-+/', '-', $slug);

        // Trim excess hyphens
        $slug = trim($slug, '-');

        return $slug;
    }

    // Function to format bytes to human-readable format
    private function formatBytes($bytes, $precision = 2) {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        // Calculate byte value in the selected unit
        $bytes /= (1 << (10 * $pow));

        // Return formatted string
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    private function generateRandomString($length = 6) {
        // List of characters to include in the random string
        $characters = '0123456789abcdefghijklmnopqrstuvwxyz';

        // Shuffle the characters and get the first $length characters
        $randomString = substr(str_shuffle($characters), 0, $length);

        return $randomString;
    }

    private function resizePNG($sourceFile, $targetWidth = 1000, $targetHeight = 1000) {
        // Load the source image
        ini_set('memory_limit', '512M');
        
        $sourceImage = @imagecreatefrompng($sourceFile);

        // Get the source image dimensions
        $sourceWidth = imagesx($sourceImage);
        $sourceHeight = imagesy($sourceImage);

        // Calculate the aspect ratio of the source image
        $sourceAspectRatio = $sourceWidth / $sourceHeight;

        // Calculate the aspect ratio of the target area
        $targetAspectRatio = $targetWidth / $targetHeight;

        // Determine the dimensions of the resized image to fill the target area without stretching or distorting
        if ($sourceAspectRatio > $targetAspectRatio) {
            // Source image is wider than target area
            $resizeWidth = $targetWidth;
            $resizeHeight = $targetWidth / $sourceAspectRatio;
        } else {
            // Source image is taller than or equal to target area
            $resizeWidth = $targetHeight * $sourceAspectRatio;
            $resizeHeight = $targetHeight;
        }

        // Create a new blank image with transparent background
        $targetImage = imagecreatetruecolor($targetWidth, $targetHeight);

        // Load the background image
        $backgroundImage = imagecreatefrompng('assets/images/images-1000x1000.png');

        // Resize the background image to fill the target area
        imagecopyresampled($targetImage, $backgroundImage, 0, 0, 0, 0, $targetWidth, $targetHeight, imagesx($backgroundImage), imagesy($backgroundImage));

        // Calculate the position to center the resized image within the target area
        $xOffset = ($targetWidth - $resizeWidth) / 2;
        $yOffset = ($targetHeight - $resizeHeight) / 2;

        // Resize and copy the source image onto the target image
        imagecopyresampled($targetImage, $sourceImage, $xOffset, $yOffset, 0, 0, $resizeWidth, $resizeHeight, $sourceWidth, $sourceHeight);

        // Add watermark
        $watermark = imagecreatefrompng('assets/images/watermark.png');
        $watermarkWidth = imagesx($watermark);
        $watermarkHeight = imagesy($watermark);
        $watermarkX = ($targetWidth - $watermarkWidth) / 2;
        $watermarkY = ($targetHeight - $watermarkHeight) / 2;
        imagecopy($targetImage, $watermark, $watermarkX, $watermarkY, 0, 0, $watermarkWidth, $watermarkHeight);

        // Save the composite image with the suffix "-500x500.png" in the uploads folder
        $pathParts = pathinfo($sourceFile);
        $targetFile = "uploads/" . date("Ymd") . "/" . $pathParts["filename"] . "-1000x1000.png";
        imagepng($targetImage, $targetFile);

        // Resize the target image to 300x300
        $resizedTargetImage = imagescale($targetImage, 300, 300);

        // Save the resized image with the suffix "-300x300.png" in the uploads folder
        $targetFile300 = "uploads/" . date("Ymd") . "/" . $pathParts["filename"] . "-500x500.png";
        imagepng($resizedTargetImage, $targetFile300);

        // Free up memory
        imagedestroy($sourceImage);
        imagedestroy($targetImage);
        imagedestroy($resizedTargetImage);

        return array($targetFile, $targetFile300);
    }


}
