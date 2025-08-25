<?php
include 'db_connection.php'; 

$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$events_per_page = 4;
$total_events_query = "SELECT COUNT(*) AS total FROM Events";
$total_events_result = mysqli_query($conn, $total_events_query);
$total_events = mysqli_fetch_assoc($total_events_result)['total'];
$total_pages = ceil($total_events / $events_per_page);

$offset = ($current_page - 1) * $events_per_page;
$events_query = "SELECT * FROM Events LIMIT $events_per_page OFFSET $offset";
$events_result = mysqli_query($conn, $events_query);

while ($event = mysqli_fetch_assoc($events_result)) {
    echo '<h3 class="event-title"> <i class="fas fa-calendar-check"></i> ' . htmlspecialchars($event['theme']) . ' (' . $event['year'] . ')</h3>';
    echo '<div class="carousel owl-carousel">';
    
    $contestants_query = "SELECT * FROM Contestants WHERE event_id = " . $event['event_id'];
    $contestants_result = mysqli_query($conn, $contestants_query);

    while ($contestant = mysqli_fetch_assoc($contestants_result)) {
        $media_query = "SELECT file_path FROM Multimedia WHERE contestant_id = " . $contestant['contestant_id'] . " LIMIT 1";
        $media_result = mysqli_query($conn, $media_query);
        $media = mysqli_fetch_assoc($media_result);

        $image_path = $media ? 'uploads/' . basename($media['file_path']) : null;
        $firstLetter = strtoupper($contestant['name'][0]);
        
        echo '<div class="card">';
        echo '<div class="box">';
        if ($image_path) {
            echo '<img src="' . htmlspecialchars($image_path) . '" alt="Contestant Image">';
        } else {
            echo '<div class="placeholder">' . htmlspecialchars($firstLetter) . '</div>';
        }
        echo '<div class="text">' . htmlspecialchars($contestant['name']) . '</div>';
        echo '<p>(' . htmlspecialchars($contestant['level']) . ' - ' . htmlspecialchars($contestant['house']) . ')</p>';
        echo '</div>'; 
        echo '</div>'; 
    }
    echo '</div>'; 
}


echo '<div id="pagination-info" data-total-pages="' . $total_pages . '" data-current-page="' . $current_page . '"></div>';
?>
