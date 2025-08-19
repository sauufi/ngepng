<?php

class ImageTags extends Database {
// Function to fetch tags from the last record in images_tags table
    public function getImageTags() {
        // Query to fetch tags from the last record in images_tags table
        $query = "SELECT tag, COALESCE(tag_view, 0) AS views
                  FROM tags
                  WHERE timestamp >= NOW() - INTERVAL 1 WEEK
                     OR (timestamp >= NOW() - INTERVAL 1 MONTH AND timestamp < NOW() - INTERVAL 1 WEEK)
                     OR (timestamp >= NOW() - INTERVAL 1 YEAR AND timestamp < NOW() - INTERVAL 1 MONTH)
                  ORDER BY views DESC
                  LIMIT 50";

        $result = $this->query($query);

        $ImageTags = [];

        // Check if there are any results
        if ($result->num_rows > 0) {
            // Loop through the result set and store the tags
            while ($row = $result->fetch_assoc()) {
                $row['slug'] = strtolower(str_replace(' ', '-', $row['tag']));
                $ImageTags[] = $row;
            }
        }

        // Free the result set
        $result->free();

        return $ImageTags;
    }
}
