<?php
class Users extends Database {
    // Method to retrieve user details by username
    public function getUserDetails($username) {
        $query = "SELECT * FROM users WHERE username = ?";
        $statement = $this->prepare($query);
        $statement->bind_param("s", $username);
        $statement->execute();
        $result = $statement->get_result();

        $userDetails = $result->fetch_assoc();

        return $userDetails;
    }

    // Method to get the total number of images associated with a user
    public function getTotalImagesByUser($username) {
        $query = "SELECT COUNT(ir.image_id) AS total_images
                  FROM users u 
                  INNER JOIN images_role ir ON u.user_id = ir.user_id
                  INNER JOIN images i ON ir.image_id = i.image_id
                  WHERE u.username = ?
                  AND i.status = 1";
        $statement = $this->prepare($query);
        $statement->bind_param("s", $username);
        $statement->execute();
        $result = $statement->get_result();

        $row = $result->fetch_assoc();

        return $row['total_images'];
    }

    // Method to retrieve images from a single user with pagination
    public function getImagesByUser($username, $currentPage, $perPage) {
        // Calculate the offset
        $offset = ($currentPage - 1) * $perPage;

        $query = "SELECT i.* 
                  FROM users u 
                  INNER JOIN images_role ir ON u.user_id = ir.user_id
                  INNER JOIN images i ON ir.image_id = i.image_id
                  WHERE u.username = ?
                  AND i.status = 1
                  ORDER BY i.image_id DESC
                  LIMIT ?, ?";
        $statement = $this->prepare($query);
        $statement->bind_param("sii", $username, $offset, $perPage);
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

        return $images;
    }
}
