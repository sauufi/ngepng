<?php
class MyImages extends Database {

    public function usernameExists($username) {
        $query = "SELECT COUNT(*) AS count FROM users WHERE username = ?";
        $statement = $this->prepare($query);
        $statement->bind_param("s", $username);
        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    public function getTotalImages($filters, $username = null) {
        // Prepare the query to count total images
        $query = "SELECT COUNT(*) AS total_images FROM images";

        // Filter by username if provided
        if (!empty($username)) {
            $query .= " INNER JOIN images_role ir ON images.image_id = ir.image_id 
                        INNER JOIN users u ON ir.user_id = u.user_id
                        WHERE u.username = ?";
            // Apply filters
            if ($filters === 'pending') {
                $query .= " AND status = 0";
            } elseif ($filters === 'approved') {
                $query .= " AND status = 1";
            } elseif ($filters === 'rejected') {
                $query .= " AND status = 2";
            }   
        }else{
            // Apply filters
            if ($filters === 'pending') {
                $query .= " WHERE status = 0";
            } elseif ($filters === 'approved') {
                $query .= " WHERE status = 1";
            } elseif ($filters === 'rejected') {
                $query .= " WHERE status = 2";
            }   
        }

        $statement = $this->prepare($query);

        // Bind parameters if username is provided
        if (!empty($username)) {
            $statement->bind_param("s", $username);
        }

        $statement->execute();
        $result = $statement->get_result();

        // Fetch the total number of images
        $row = $result->fetch_assoc();
        return $row['total_images'];
    }


    public function getAllUsernames($filters) {
        // Prepare the query to fetch usernames
        $query = "SELECT DISTINCT u.username
                  FROM images i 
                  INNER JOIN images_role ir ON i.image_id = ir.image_id 
                  INNER JOIN users u ON ir.user_id = u.user_id
                  ORDER BY u.username ASC";
        $statement = $this->prepare($query);
        $statement->execute();
        $result = $statement->get_result();

        // Fetch usernames
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row['username'];
        }

        return $users;
    }

    public function getAllImages($filters, $username, $currentPage, $perPage) {
        // Calculate the offset
        $offset = ($currentPage - 1) * $perPage;

        // Prepare the query to fetch images with user_id, username, and associated tags
        $query = "SELECT i.*, ir.user_id, u.username, GROUP_CONCAT(t.tag ORDER BY it.id ASC SEPARATOR ', ') AS tags
                  FROM images i 
                  INNER JOIN images_role ir ON i.image_id = ir.image_id 
                  INNER JOIN users u ON ir.user_id = u.user_id
                  LEFT JOIN images_tags it ON i.image_id = it.image_id
                  LEFT JOIN tags t ON it.tag_id = t.tag_id";

        // Filter by username
        if (!empty($username)) {
            $query .= " WHERE u.username = ?";
            // Apply filters
            if ($filters === 'pending') {
                $query .= " AND i.status = 0";
            } elseif ($filters === 'approved') {
                $query .= " AND i.status = 1";
            } elseif ($filters === 'rejected') {
                $query .= " AND i.status = 2";
            }
        }else{
            // Apply filters
            if ($filters === 'pending') {
                $query .= " WHERE i.status = 0";
            } elseif ($filters === 'approved') {
                $query .= " WHERE i.status = 1";
            } elseif ($filters === 'rejected') {
                $query .= " WHERE i.status = 2";
            }
        }

        $query .= " GROUP BY i.image_id, ir.user_id, u.username
                    ORDER BY i.image_id DESC 
                    LIMIT ?, ?";
        $statement = $this->prepare($query);
        
        // Bind parameters
        if (!empty($username)) {
            $statement->bind_param("sii", $username, $offset, $perPage);
        } else {
            $statement->bind_param("ii", $offset, $perPage);
        }

        $statement->execute();
        $result = $statement->get_result();

        // Fetch images with user_id, username, and associated tags
        $images = [];
        while ($row = $result->fetch_assoc()) {

            $filenameParts = pathinfo($row['image']);
            $thumbnailx1000 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-1000x1000.{$filenameParts['extension']}";
            $thumbnailx500 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-500x500.{$filenameParts['extension']}";
            $row['thumbnailx1000'] = $thumbnailx1000;
            $row['thumbnailx500'] = $thumbnailx500;

            $images[] = $row;
        }

        return $images;
    }



    public function updateImageStatus($image_id, $status) {
        // Prepare the query to update the status of the image in the database
        $query = "UPDATE images SET status = ? WHERE image_id = ?";
        $statement = $this->prepare($query);
        $statement->bind_param('ii', $status, $image_id);
        $result = $statement->execute();

        // Return true if the update was successful, false otherwise
        return $result;
    }


}
?>
