<?php

class Home extends Database {
    // Method to retrieve the latest images from the database
    public function getLatestImages($limit = 24) {
        // Prepare the query to fetch latest images
        $query = "SELECT image_id, title, slug, image FROM images WHERE status = 1 ORDER BY created_at DESC LIMIT ?";
        $statement = $this->prepare($query);
        $statement->bind_param("i", $limit);
        $statement->execute();
        $result = $statement->get_result();

        // Fetch latest images
        $latestImages = [];
        while ($row = $result->fetch_assoc()) {

            $filenameParts = pathinfo($row['image']);
            $thumbnailx1000 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-1000x1000.{$filenameParts['extension']}";
            $thumbnailx500 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-500x500.{$filenameParts['extension']}";
            $row['thumbnailx1000'] = $thumbnailx1000;
            $row['thumbnailx500'] = $thumbnailx500;

            $latestImages[] = $row;
        }

        return $latestImages;
    }
}

?>
