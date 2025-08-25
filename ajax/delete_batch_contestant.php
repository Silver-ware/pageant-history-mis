<?php
include('db_connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['contestant_ids']) && is_array($_POST['contestant_ids'])) {
        $contestantIds = $_POST['contestant_ids'];

        $placeholders = implode(',', array_fill(0, count($contestantIds), '?'));
        $query = "DELETE FROM Contestants WHERE contestant_id IN ($placeholders)";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param(str_repeat('i', count($contestantIds)), ...$contestantIds);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid contestant IDs.']);
    }
}
$conn->close();
?>
