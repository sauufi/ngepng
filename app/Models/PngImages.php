<?php

class PngImages extends Database {

    // Method to retrieve the latest images from the database
    public function getNewImages($currentPage, $perPage) {
        // Calculate the offset
        $offset = ($currentPage - 1) * $perPage;

        // Prepare the query to fetch latest images
        $query = "SELECT image_id, title, slug, image, size, resolution FROM images WHERE status = 1 ORDER BY image_id DESC LIMIT ?, ?";
        $statement = $this->prepare($query);
        $statement->bind_param("ii", $offset, $perPage);
        $statement->execute();
        $result = $statement->get_result();

        // Fetch latest images
        $images = [];
        while ($row = $result->fetch_assoc()) {

            $filenameParts = pathinfo($row['image']);
            $thumbnailx1000 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-1000x1000.{$filenameParts['extension']}";
            $thumbnailx500 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-500x500.{$filenameParts['extension']}";
            $row['thumbnailx1000'] = $thumbnailx1000;
            $row['thumbnailx500'] = $thumbnailx500;

            $images[] = $row;
        }

        // Fetch total number of images
        $queryTotal = "SELECT COUNT(*) as total_images FROM images WHERE status = 1";
        $resultTotal = $this->query($queryTotal);
        $totalImagesRow = $resultTotal->fetch_assoc();
        $totalImages = $totalImagesRow['total_images'];

        // Add total number of images to the result array
        $images['total_images'] = $totalImages;

        return $images;
    }

    public function getTrendingImages($currentPage, $perPage) {
        // Calculate the offset
        $offset = ($currentPage - 1) * $perPage;

        // Prepare the query to fetch latest images
        $query = "SELECT i.image_id, i.title, i.slug, i.image, COALESCE(ic.image_view, 0) AS views
                  FROM images i
                  LEFT JOIN images_count ic ON i.image_id = ic.image_id
                  WHERE ic.timestamp >= NOW() - INTERVAL 1 WEEK AND i.status = 1
                     OR (ic.timestamp >= NOW() - INTERVAL 1 MONTH AND ic.timestamp < NOW() - INTERVAL 1 WEEK) AND i.status = 1
                     OR (ic.timestamp >= NOW() - INTERVAL 1 YEAR AND ic.timestamp < NOW() - INTERVAL 1 MONTH) AND i.status = 1
                  ORDER BY views DESC
                  LIMIT ?, ?";

        $statement = $this->prepare($query);
        $statement->bind_param("ii", $offset, $perPage);
        $statement->execute();
        $result = $statement->get_result();

        $images = [];
        while ($row = $result->fetch_assoc()) {

            $filenameParts = pathinfo($row['image']);
            $thumbnailx1000 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-1000x1000.{$filenameParts['extension']}";
            $thumbnailx500 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-500x500.{$filenameParts['extension']}";
            $row['thumbnailx1000'] = $thumbnailx1000;
            $row['thumbnailx500'] = $thumbnailx500;
            
            $images[] = $row;
        }

        // Fetch total number of images
        $queryTotal = "SELECT COUNT(*) as total_images
                       FROM images i
                       LEFT JOIN images_count ic ON i.image_id = ic.image_id
                       WHERE ic.timestamp >= NOW() - INTERVAL 1 WEEK AND i.status = 1
                       OR (ic.timestamp >= NOW() - INTERVAL 1 MONTH AND ic.timestamp < NOW() - INTERVAL 1 WEEK) AND i.status = 1
                       OR (ic.timestamp >= NOW() - INTERVAL 1 YEAR AND ic.timestamp < NOW() - INTERVAL 1 MONTH) AND i.status = 1";

        $resultTotal = $this->query($queryTotal);
        $totalImagesRow = $resultTotal->fetch_assoc();
        $totalImages = $totalImagesRow['total_images'];

        // Add total number of images to the result array
        $images['total_images'] = $totalImages;

        return $images;
    }

    public function getPopularImages($currentPage, $perPage) {
        // Calculate the offset
        $offset = ($currentPage - 1) * $perPage;

        // Prepare the query to fetch latest images
        $query = "SELECT i.image_id, i.title, i.slug, i.image, COALESCE(ic.image_view, 0) AS views
                  FROM images i
                  LEFT JOIN images_count ic ON i.image_id = ic.image_id
                  WHERE i.status = 1
                  ORDER BY views DESC
                  LIMIT ?, ?";

        $statement = $this->prepare($query);
        $statement->bind_param("ii", $offset, $perPage);
        $statement->execute();
        $result = $statement->get_result();

        $images = [];
        while ($row = $result->fetch_assoc()) {

            $filenameParts = pathinfo($row['image']);
            $thumbnailx1000 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-1000x1000.{$filenameParts['extension']}";
            $thumbnailx500 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-500x500.{$filenameParts['extension']}";
            $row['thumbnailx1000'] = $thumbnailx1000;
            $row['thumbnailx500'] = $thumbnailx500;
            
            $images[] = $row;
        }

        // Fetch total number of images
        $queryTotal = "SELECT COUNT(*) as total_images
                       FROM images i
                       LEFT JOIN images_count ic ON i.image_id = ic.image_id
                       WHERE i.status = 1";
                        
        $resultTotal = $this->query($queryTotal);
        $totalImagesRow = $resultTotal->fetch_assoc();
        $totalImages = $totalImagesRow['total_images'];

        // Add total number of images to the result array
        $images['total_images'] = $totalImages;

        return $images;
    }


    public function getCategoriesImages($currentPage, $perPage) {
        // Calculate the offset
        $offset = ($currentPage - 1) * $perPage;

        // Query to fetch tags from the last record in images_tags table
        $query = "SELECT tag
                  FROM tags
                  WHERE timestamp >= NOW() - INTERVAL 1 WEEK
                     AND NOT tag REGEXP '[0-9]'
                     OR (timestamp >= NOW() - INTERVAL 1 MONTH AND timestamp < NOW() - INTERVAL 1 WEEK)
                     AND NOT tag REGEXP '[0-9]'
                     OR (timestamp >= NOW() - INTERVAL 1 YEAR AND timestamp < NOW() - INTERVAL 1 MONTH)
                     AND NOT tag REGEXP '[0-9]'
                  ORDER BY tag ASC
                  LIMIT ?, ?";

        $statement = $this->prepare($query);
        $statement->bind_param("ii", $offset, $perPage);
        $statement->execute();
        $result = $statement->get_result();


        $images = [];

        // Check if there are any results
        if ($result->num_rows > 0) {
            // Loop through the result set and store the tags
            while ($row = $result->fetch_assoc()) {
                $row['slug'] = strtolower(str_replace(' ', '-', $row['tag']));
                $images[] = $row;
            }
        }
        else {
            // If no results found
            header("Location: /categories.html");
        }


        // Fetch total number of images
        $queryTotal = "SELECT COUNT(*) as total_images
                       FROM tags
                       WHERE timestamp >= NOW() - INTERVAL 1 WEEK
                       AND NOT tag REGEXP '[0-9]'
                       OR (timestamp >= NOW() - INTERVAL 1 MONTH AND timestamp < NOW() - INTERVAL 1 WEEK)
                       AND NOT tag REGEXP '[0-9]'
                       OR (timestamp >= NOW() - INTERVAL 1 YEAR AND timestamp < NOW() - INTERVAL 1 MONTH)
                       AND NOT tag REGEXP '[0-9]'";
                        
        $resultTotal = $this->query($queryTotal);
        $totalImagesRow = $resultTotal->fetch_assoc();
        $totalImages = $totalImagesRow['total_images'];

        // Add total number of images to the result array
        $images['total_images'] = $totalImages;

        // Free the result set
        $result->free();


        return $images;
    }

    public function getTrendingTags($currentPage, $perPage) {
        // Calculate the offset
        $offset = ($currentPage - 1) * $perPage;

        // Query to fetch tags from the last record in images_tags table
        $query = "SELECT tag, COALESCE(tag_view, 0) AS views
                  FROM tags
                  WHERE timestamp >= NOW() - INTERVAL 1 WEEK
                     OR (timestamp >= NOW() - INTERVAL 1 MONTH AND timestamp < NOW() - INTERVAL 1 WEEK)
                     OR (timestamp >= NOW() - INTERVAL 1 YEAR AND timestamp < NOW() - INTERVAL 1 MONTH)
                  ORDER BY views DESC
                  LIMIT ?, ?";

        $statement = $this->prepare($query);
        $statement->bind_param("ii", $offset, $perPage);
        $statement->execute();
        $result = $statement->get_result();


        $images = [];

        // Check if there are any results
        if ($result->num_rows > 0) {
            // Loop through the result set and store the tags
            while ($row = $result->fetch_assoc()) {
                $row['slug'] = strtolower(str_replace(' ', '-', $row['tag']));
                $images[] = $row;
            }
        }


        // Fetch total number of images
        $queryTotal = "SELECT COUNT(*) as total_images
                       FROM tags
                       WHERE timestamp >= NOW() - INTERVAL 1 WEEK
                       OR (timestamp >= NOW() - INTERVAL 1 MONTH AND timestamp < NOW() - INTERVAL 1 WEEK)
                       OR (timestamp >= NOW() - INTERVAL 1 YEAR AND timestamp < NOW() - INTERVAL 1 MONTH)";
                        
        $resultTotal = $this->query($queryTotal);
        $totalImagesRow = $resultTotal->fetch_assoc();
        $totalImages = $totalImagesRow['total_images'];

        // Add total number of images to the result array
        $images['total_images'] = $totalImages;

        // Free the result set
        $result->free();


        return $images;
    }
}
