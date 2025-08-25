<?php
include('db_connection.php');

if (isset($_GET['event_id'])) {
    $eventId = $_GET['event_id'];
    
    $sql = "SELECT event_id, theme, date, description FROM Events WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $eventId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $eventData = $result->fetch_assoc();
        echo json_encode($eventData); 
    } else {
        echo json_encode([]); 
    }
}

$conn->close();
?>
