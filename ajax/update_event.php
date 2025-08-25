<?php
include('db_connection.php');


if (isset($_POST['event_id'], $_POST['theme'], $_POST['date'], $_POST['description'])) {
    $eventId = $_POST['event_id'];
    $theme = $_POST['theme'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    
    $sql = "UPDATE Events SET theme = ?, date = ?, description = ? WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sssi', $theme, $date, $description, $eventId);

    if ($stmt->execute()) {
        echo 'success'; 
    } else {
        echo 'failure'; 
    }
}

$conn->close();
?>
