<?php
include '../db_connection.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentEventId = isset($_POST['current_event_id']) ? intval($_POST['current_event_id']) : null;
    $direction = $_POST['direction'] ?? null;
    $lastEvent = isset($_POST['last_event']) ? filter_var($_POST['last_event'], FILTER_VALIDATE_BOOLEAN) : false;

    if (!$currentEventId || !$direction) {
        echo "Invalid request";
        exit;
    }
    if ($lastEvent) {
      $query = "SELECT e.event_id, e.year, e.theme, em.media_id, em.title, em.description, em.file_path, em.media_format 
                FROM Events e
                LEFT JOIN EventMedia em ON e.event_id = em.event_id AND em.type = 'gallery'
                WHERE e.event_id = $currentEventId";
    } else {
      $query = $direction === 'next'
        ? "SELECT e.event_id, e.year, e.theme, em.media_id, em.title, em.description, em.file_path, em.media_format 
            FROM Events e
            LEFT JOIN EventMedia em ON e.event_id = em.event_id AND em.type = 'gallery'
            WHERE e.event_id = (
                SELECT MAX(event_id) 
                FROM Events 
                WHERE event_id < $currentEventId
            )"
        : "SELECT e.event_id, e.year, e.theme, em.media_id, em.title, em.description, em.file_path, em.media_format 
            FROM Events e
            LEFT JOIN EventMedia em ON e.event_id = em.event_id AND em.type = 'gallery'
            WHERE e.event_id = (
                SELECT MIN(event_id) 
                FROM Events 
                WHERE event_id > $currentEventId
            )";
    }
    $result = mysqli_query($conn, $query);
    $galleryItems = [];
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $galleryItems[] = $row;
        }
        include 'generate_gallery.php'; 
    } else {   
        echo "<div class='gallery'>";
          echo "<div class='no-gallery-message' data-last-event-id='" . $currentEventId . "'>No more galleries available in this direction.</div>";
        echo "</div>";
    }

    mysqli_close($conn);
}
?>
