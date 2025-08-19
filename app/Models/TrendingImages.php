<?php

class TrendingImages extends Database {

    public function getTrendingImages() {
        $query = "SELECT i.image_id, i.title, i.slug, i.image, COALESCE(ic.image_view, 0) AS views
                  FROM images i
                  LEFT JOIN images_count ic ON i.image_id = ic.image_id
                  WHERE ic.timestamp >= NOW() - INTERVAL 1 WEEK AND i.status = 1
                     OR (ic.timestamp >= NOW() - INTERVAL 1 MONTH AND ic.timestamp < NOW() - INTERVAL 1 WEEK) AND i.status = 1
                     OR (ic.timestamp >= NOW() - INTERVAL 1 YEAR AND ic.timestamp < NOW() - INTERVAL 1 MONTH) AND i.status = 1
                  ORDER BY views DESC
                  LIMIT 24";

        $result = $this->query($query);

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
