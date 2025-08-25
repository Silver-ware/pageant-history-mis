<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['media_id'])) {
    $mediaId = intval($_POST['media_id']);

    $query = "SELECT title, description, file_path FROM EventMedia WHERE media_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $mediaId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $media = $result->fetch_assoc();
        echo json_encode([
            'success' => true,
            'title' => $media['title'],
            'description' => $media['description'],
            'file_path' => 'uploads/' . basename($media['file_path']),
        ]);
    } else {
        echo json_encode(['success' => false]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false]);
}
?>
