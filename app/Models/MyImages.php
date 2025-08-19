<?php
class MyImages extends Database {

    public function getTotalImagesByUserId($userId, $filters) {
        // Prepare the query to count total images for the user
        $query = "SELECT COUNT(*) AS total_images
                  FROM images_role ir
                  INNER JOIN images i ON ir.image_id = i.image_id
                  WHERE ir.user_id = ?";
        // Apply filters
        if ($filters === 'pending') {
            $query .= " AND i.status = 0";
        } elseif ($filters === 'approved') {
            $query .= " AND i.status = 1";
        } elseif ($filters === 'rejected') {
            $query .= " AND i.status = 2";
        }
        $statement = $this->prepare($query);
        $statement->bind_param("i", $userId);
        $statement->execute();
        $result = $statement->get_result();

        // Fetch the total number of images
        $row = $result->fetch_assoc();
        return $row['total_images'];
    }

    public function getImagesByUserId($userId, $filters, $currentPage, $perPage) {
        // Calculate the offset
        $offset = ($currentPage - 1) * $perPage;

        // Prepare the main query to fetch images with pagination and associated tags
        $query = "SELECT i.*, GROUP_CONCAT(t.tag ORDER BY it.id ASC SEPARATOR ', ') AS tags
                  FROM images_role AS ir
                  INNER JOIN images AS i ON ir.image_id = i.image_id
                  LEFT JOIN images_tags AS it ON i.image_id = it.image_id
                  LEFT JOIN tags AS t ON it.tag_id = t.tag_id
                  WHERE ir.user_id = ?";

        // Apply filters
        if ($filters === 'pending') {
            $query .= " AND i.status = 0";
        } elseif ($filters === 'approved') {
            $query .= " AND i.status = 1";
        } elseif ($filters === 'rejected') {
            $query .= " AND i.status = 2";
        }

        $query .= " GROUP BY i.image_id
                    ORDER BY i.image_id DESC
                    LIMIT ?, ?";

        $statement = $this->prepare($query);
        $statement->bind_param("iii", $userId, $offset, $perPage);
        $statement->execute();
        $result = $statement->get_result();

        // Fetch images with associated tags
        $images = [];
        while ($row = $result->fetch_assoc()) {

            $filenameParts = pathinfo($row['image']);
            $thumbnailx1000 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-1000x1000.{$filenameParts['extension']}";
            $thumbnailx500 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-500x500.{$filenameParts['extension']}";
            $row['thumbnailx1000'] = $thumbnailx1000;
            $row['thumbnailx500'] = $thumbnailx500;

            // Add the modified row to the images array
            $images[] = $row;
        }

        return $images;
    }

}