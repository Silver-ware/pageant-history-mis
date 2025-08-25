<?php
include('db_connection.php');
if (isset($_POST['event_id'])) {
    $event_id = intval($_POST['event_id']);
    $sql = "DELETE FROM Events WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $event_id);

    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'error';
    }

    $stmt->close();
    $conn->close();
}
?>
