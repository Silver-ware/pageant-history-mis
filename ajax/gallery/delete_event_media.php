<?php
require_once '../db_connection.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $media_id = intval($_POST['media_id']); 
  
  if (!$conn) {
      die(json_encode(['success' => false, 'error' => 'Database connection failed']));
  }
  $stmt = $conn->prepare('DELETE FROM EventMedia WHERE media_id = ?');
  if ($stmt) {
      $stmt->bind_param('i', $media_id); 
      $success = $stmt->execute(); 
      $stmt->close(); 
      echo json_encode(['success' => $success]);
  } else {
      echo json_encode(['success' => false, 'error' => 'Failed to prepare statement']);
  }
  $conn->close();
}
?>