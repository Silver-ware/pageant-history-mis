<?php
include('db_connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contestant_id'])) {
    $contestantId = intval($_POST['contestant_id']);

    $stmt = $conn->prepare("DELETE FROM Contestants WHERE contestant_id = ?");
    $stmt->bind_param("i", $contestantId);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to delete contestant or contestant not found.']);
    }

    $stmt->close();
    $conn->close();
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid request.']);
?>
