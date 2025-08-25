<?php
include('db_connection.php');

if (isset($_GET['event_id'])) {
    $eventId = intval($_GET['event_id']);
    $query = "SELECT COUNT(*) as total FROM Contestants WHERE event_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $eventId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    echo json_encode(['hasContestants' => $row['total'] > 0]);

    $stmt->close();
} else {
    echo json_encode(['error' => 'Missing event_id parameter']);
}

$conn->close();
?>
