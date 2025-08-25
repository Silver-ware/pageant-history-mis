<?php
include('db_connection.php');

$events_per_page = 4;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $events_per_page;
$events_query = "SELECT * FROM Events LIMIT $events_per_page OFFSET $offset";
$events_result = mysqli_query($conn, $events_query);

while ($event = mysqli_fetch_assoc($events_result)) {
    echo '<h3 class="event-title"> <i class="fas fa-calendar-check"></i>' . '  ' . htmlspecialchars($event['theme']) . ' (' . $event['year'] . ')</h3>';
    echo '<div class="carousel owl-carousel">';
    
    $contestants_query = "SELECT * FROM Contestants WHERE event_id = " . $event['event_id'];
    $contestants_result = mysqli_query($conn, $contestants_query);
    
    if (mysqli_num_rows($contestants_result) == 0) {
        echo '<p class="no-contestants-message">No contestants available for this event.</p>';
    } else {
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
            
            $award_query = "SELECT name FROM Awards WHERE recipient = " . $contestant['contestant_id'];
            $award_result = mysqli_query($conn, $award_query);
            if ($award = mysqli_fetch_assoc($award_result)) {
                echo '<p><strong>Award:</strong> ' . htmlspecialchars($award['name']) . '</p>';
            }
            echo '</div>'; 
            echo '</div>'; 
        }
    }

    echo '</div>'; 
}
?>
