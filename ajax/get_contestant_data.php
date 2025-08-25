<?php
include('db_connection.php');

if (isset($_GET['contestant_id'])) {
    $contestantId = intval($_GET['contestant_id']);

    $query = "SELECT name, category, level, house FROM Contestants WHERE contestant_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $contestantId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'Contestant not found']);
    }

    $stmt->close();
}
$conn->close();
?>
