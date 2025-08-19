<?php

class Preview extends Database {
    public function getSingleImage($slug) {
        // Remove any characters that are not alphanumeric or hyphen
        $slug = preg_replace('/[^a-zA-Z0-9\-]/', '', $slug);

        // Check if the slug is empty after removing invalid characters
        if (empty($slug)) {
            // Redirect to the homepage
            header("Location: /");
            exit; // Stop further execution
        }

        // Prepare and execute the query to fetch the image with the sanitized slug
        $query = "SELECT i.*, u.username, GROUP_CONCAT(t.tag ORDER BY it.id ASC) AS tags
                  FROM images i
                  INNER JOIN images_role ir ON i.image_id = ir.image_id
                  INNER JOIN users u ON ir.user_id = u.user_id
                  LEFT JOIN images_tags it ON i.image_id = it.image_id
                  LEFT JOIN tags t ON it.tag_id = t.tag_id
                  WHERE i.slug = ?
                  AND i.status = 1
                  GROUP BY i.image_id, u.username";
        $statement = $this->prepare($query);
        $statement->bind_param("s", $slug);
        $statement->execute();
        $result = $statement->get_result();

        // Check if an image was found with the provided slug
        if ($result->num_rows === 0) {
            // Redirect to the homepage
            header("Location: /");
            exit; // Stop further execution
        }

        // Fetch the image data
        $image = $result->fetch_assoc();

        // Modify the filename to add '-500x500' before the extension
        $filenameParts = pathinfo($image['image']);
        $image_download    = "/png/{$filenameParts['dirname']}/ngepng-{$image['slug']}_{$filenameParts['filename']}.{$filenameParts['extension']}";
        $image['image_download'] = $image_download;

        // Add the modified filename to the image data 
        $thumbnailx1000 = "/png/{$filenameParts['dirname']}/ngepng-{$image['slug']}_{$filenameParts['filename']}-1000x1000.{$filenameParts['extension']}";
        $thumbnailx500 = "/png/{$filenameParts['dirname']}/ngepng-{$image['slug']}_{$filenameParts['filename']}-500x500.{$filenameParts['extension']}";
        $image['thumbnailx1000'] = $thumbnailx1000;
        $image['thumbnailx500'] = $thumbnailx500;

        $image['keywords'] = $image['tags'];

        // Convert the comma-separated tags string to an array
        $ImageTags = explode(',', $image['tags']);

        // Add the tag-slug to the array
        $image['tags'] = [];

        // Loop through each tag to generate slugs and add them to the array
        foreach ($ImageTags as $tag) {
            // Generate the slug for the current tag and replace spaces with hyphens
            $row['tag'] = $tag;
            $row['slug'] = str_replace(' ', '-', $tag);
            
            // Add the slug to the tags_slugs array
            $image['tags'][] = $row;
        }

        return $image;
    }

    public function incrementImageView($imageId) {
        // Prepare and execute the SQL query to increment the image_view count and update the timestamp
        $query = "UPDATE images_count SET image_view = image_view + 1, timestamp = NOW() WHERE image_id = ?";
        $statement = $this->prepare($query);
        $statement->bind_param("s", $imageId);
        $statement->execute();
        $statement->close();
    }

    // Method to get similar images based on title
    public function getSimilarImages($imageId, $limit = 24) {
        // Retrieve the title of the single image
        $title = $this->getImageTitle($imageId);

        // Query for images with similar titles
        $query = "SELECT image_id, title, slug, image, resolution, size
                  FROM images 
                  WHERE image_id != ? AND (title LIKE ? OR ";

        // Create placeholders for each word in the title
        $titleWords = explode(" ", $title);
        $wordConditions = [];
        $params = array(); // Construct parameters array
        $params[] = $imageId;

        foreach ($titleWords as $word) {
            // Exclude specific words from search
            if (!in_array(strtolower($word), ["free", "png", "images", "hd", "logo"])) {
                $wordConditions[] = "title LIKE ?";
                $wordWildcard = '%' . $word . '%';
                $params[] = $wordWildcard;
            }
        }

        $query .= implode(" OR ", $wordConditions) . ")";

        $query .= " AND status = 1 ORDER BY image_id DESC LIMIT ?";

        $statement = $this->prepare($query);

        // Bind parameters for full title search
        $titleWildcard = '%' . $title . '%';
        $params[] = $titleWildcard;

        // Bind limit parameter
        $params[] = $limit;

        // Dynamically create the types string
        $types = str_repeat("s", count($params)-1);

        // Bind parameters
        $statement->bind_param("i".$types, ...$params);

        $statement->execute();
        $result = $statement->get_result();

        // Fetch similar images
        $similarImages = [];
        while ($row = $result->fetch_assoc()) {

            $filenameParts = pathinfo($row['image']);
            $thumbnailx1000 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-1000x1000.{$filenameParts['extension']}";
            $thumbnailx500 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-500x500.{$filenameParts['extension']}";
            $row['thumbnailx1000'] = $thumbnailx1000;
            $row['thumbnailx500'] = $thumbnailx500;

            $similarImages[] = $row;
        }

        return $similarImages;
    }

     // Helper method to retrieve the title of a single image
    private function getImageTitle($imageId) {
        $query = "SELECT title FROM images WHERE image_id = ? AND status = 1";
        $statement = $this->prepare($query);
        $statement->bind_param("i", $imageId);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();

        return $row['title'];
    }
}
