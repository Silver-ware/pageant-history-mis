<?php
include('db_connection.php');

if (isset($_GET['search'])) {
    $searchTerm = mysqli_real_escape_string($conn, $_GET['search']);

    $query = "SELECT * FROM Contestants WHERE name LIKE '%$searchTerm%' OR level LIKE '%$searchTerm%' OR house LIKE '%$searchTerm%' LIMIT 12";
    $result = mysqli_query($conn, $query);

    echo '<div class="contestants-container">'; 

    if (mysqli_num_rows($result) != 0) {
        while ($contestant = mysqli_fetch_assoc($result)) {
            
            $media_query = "SELECT file_path FROM Multimedia WHERE contestant_id = " . $contestant['contestant_id'] . " LIMIT 1";
            $media_result = mysqli_query($conn, $media_query);
            $media = mysqli_fetch_assoc($media_result);
            $image_path = $media ? 'uploads/' . basename($media['file_path']) : null;
            $firstLetter = strtoupper($contestant['name'][0]);

            echo '<div class="contestant-card" data-contestant-id="' . htmlspecialchars($contestant['contestant_id']) . '">';
            echo '<div class="contestant-box">';

            if ($image_path) {
                echo '<div class="profile-picture">';
                echo '<img src="' . htmlspecialchars($image_path) . '" alt="Contestant Image">';
                echo '</div>';
            } else {
                echo '<div class="profile-placeholder">' . htmlspecialchars($firstLetter) . '</div>';
            }
            
            echo '<div class="text-container">';
            echo '<h3 class="contestant-name">' . htmlspecialchars($contestant['name']) . '</h3>';
            echo '<p class="contestant-info">(' . htmlspecialchars($contestant['level']) . ' - ' . htmlspecialchars($contestant['house']) . ')</p>';

            $award_query = "SELECT name FROM Awards WHERE recipient = " . $contestant['contestant_id'];
            $award_result = mysqli_query($conn, $award_query);
            if ($award = mysqli_fetch_assoc($award_result)) {
                echo '<p class="contestant-award"><strong>Award:</strong> ' . htmlspecialchars($award['name']) . '</p>';
            }

            echo '</div>'; 
            echo '</div>'; 
            echo '</div>'; 
        }
    } else {
        echo '<p class="no-search-result">No contestants matched the given text.</p>';
    }
    
    echo '</div>'; 
}
?>
