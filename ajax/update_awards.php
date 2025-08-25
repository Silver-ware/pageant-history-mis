<?php
include('db_connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contestantId = $_POST['contestant_id'];
    $awards = $_POST['awards']; 

    $delete_sql = "DELETE FROM Awards WHERE recipient = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param('i', $contestantId);
    $stmt->execute();

    foreach ($awards as $award) {
        $insert_sql = "INSERT INTO Awards (recipient, name) VALUES (?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param('is', $contestantId, $award);
        $stmt->execute();
    }

    echo "Awards updated successfully";
} else {
    echo "Invalid request method";
}
?>
