<?php
class Search extends Database {
    public function searchImages($keyword, $currentPage, $perPage) {
        // Escape the keyword to prevent SQL injection
        $keyword = '%' . $this->real_escape_string($keyword) . '%';

        // Prepare the query to search for images by tag
        $query = "SELECT i.title, i.slug, i.image, i.resolution, i.size
                  FROM images i
                  INNER JOIN images_tags it ON i.image_id = it.image_id
                  INNER JOIN tags t ON it.tag_id = t.tag_id
                  WHERE t.tag LIKE ?
                  AND i.status = 1
                  UNION
                  SELECT title, slug, image, resolution, size
                  FROM images 
                  WHERE title LIKE ?
                  AND status = 1";
        $statement = $this->prepare($query);
        $statement->bind_param('ss', $keyword, $keyword);
        $statement->execute();

        // Get the result
        $result = $statement->get_result();

        // Count the total number of rows
        $totalRows = $result->num_rows;

        // Adjust the query for pagination
        $offset = ($currentPage - 1) * $perPage;
        $query .= " LIMIT ?, ?";
        $statement = $this->prepare($query);
        $statement->bind_param('ssii', $keyword, $keyword, $offset, $perPage);
        $statement->execute();

        // Get the result
        $result = $statement->get_result();

        // Fetch matching images
        $images = [];
        while ($row = $result->fetch_assoc()) {

            $filenameParts = pathinfo($row['image']);
            $thumbnailx1000 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-1000x1000.{$filenameParts['extension']}";
            $thumbnailx500 = "/png/{$filenameParts['dirname']}/ngepng-{$row['slug']}_{$filenameParts['filename']}-500x500.{$filenameParts['extension']}";
            $row['thumbnailx1000'] = $thumbnailx1000;
            $row['thumbnailx500'] = $thumbnailx500;

            $images[] = $row;
        }

        return ['images' => $images, 'totalRows' => $totalRows];
    }

    public function incrementTagsView($keyword) {

        $keyword = strtolower($this->real_escape_string($keyword));

        // Prepare and execute the SQL query to increment the image_view count and update the timestamp
        $query = "UPDATE tags SET tag_view = tag_view + 1, timestamp = NOW() WHERE tag = ?";
        $statement = $this->prepare($query);
        $statement->bind_param("s", $keyword);
        $statement->execute();

        return $statement;
    }

}
