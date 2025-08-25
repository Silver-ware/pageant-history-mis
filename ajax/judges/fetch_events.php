<?php
include '../db_connection.php';

$query = "SELECT * FROM Events ORDER BY event_id DESC"; 
$result = mysqli_query($conn, $query);

if (!$result) {
    echo "<option value='' class='text-red-500'>Error fetching events: " . htmlspecialchars(mysqli_error($conn)) . "</option>";
    exit;
}

if (mysqli_num_rows($result) > 0) {
    echo "<option value='' disabled selected>Select an event</option>"; 
    while ($row = mysqli_fetch_assoc($result)) {
        $event_id = htmlspecialchars($row['event_id']);
        $event_name = htmlspecialchars($row['theme']);
        echo "<option value='$event_id'>$event_name</option>";
    }
} else {
    echo "<option value='' disabled>No events found</option>";
}

mysqli_close($conn);
?>
