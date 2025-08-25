<?php
require_once '../db_connection.php'; 

if (isset($_POST['mediaIds']) && is_array($_POST['mediaIds'])) {
    $mediaIds = $_POST['mediaIds'];
    $placeholders = implode(',', array_fill(0, count($mediaIds), '?')); 
    $sql = "DELETE FROM EventMedia WHERE media_id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat('i', count($mediaIds)), ...$mediaIds);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
}
?>
