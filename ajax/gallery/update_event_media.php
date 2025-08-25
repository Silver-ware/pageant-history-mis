<?php
require_once '../db_connection.php'; 

if (isset($_FILES['media_file']) && isset($_POST['media_id'])) {
  $file = $_FILES['media_file'];
  $media_id = $_POST['media_id'];
  if ($file['error'] !== UPLOAD_ERR_OK) {
      echo json_encode(['success' => false, 'message' => 'File upload error.']);
      exit;
  }
  
  $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4']; 
  if (!in_array($file['type'], $allowedTypes)) {
      echo json_encode(['success' => false, 'message' => 'Invalid file type.']);
      exit;
  }
  
  $filePath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . basename($file['name']);
  $filePath = str_replace(DIRECTORY_SEPARATOR, "/", $filePath);

  if (move_uploaded_file($file['tmp_name'], $filePath)) {
      $query = "UPDATE EventMedia SET file_path = ? WHERE media_id = ?";
      $stmt = mysqli_prepare($conn, $query);
      mysqli_stmt_bind_param($stmt, 'si', $filePath, $media_id);

      if (mysqli_stmt_execute($stmt)) {
          echo json_encode(['success' => true, 'file_path' => $filePath]);
      } else {
          echo json_encode(['success' => false, 'message' => 'Failed to update media source in database.']);
      }

      mysqli_stmt_close($stmt);
  } else {
      echo json_encode(['success' => false, 'message' => 'File upload failed.']);
  }
} else {
  echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}

mysqli_close($conn);
?>
