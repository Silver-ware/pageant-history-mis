<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mediaId = isset($_POST['media_id']) ? $_POST['media_id'] : 0; 
    $eventTitle = isset($_POST['event-title']) ? $_POST['event-title'] : '';
    $eventDescription = isset($_POST['event-description']) ? $_POST['event-description'] : '';
    $eventImage = isset($_FILES['event-image']) ? $_FILES['event-image'] : null;

    $response = array();
    $filePath = null;
    if ($eventImage && $eventImage['error'] == 0) {
        
        $uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR;
        $fileName = basename($eventImage['name']);
        $filePath = $uploadDir . basename($fileName);
        $filePath = str_replace(DIRECTORY_SEPARATOR, "/", $filePath); 
        
        if (move_uploaded_file($eventImage['tmp_name'], $filePath)) {
            $filePath = htmlspecialchars($filePath); 
        } else {
            echo json_encode(['error' => 'Failed to upload the image.']);
            exit;
        }
    }

    
    if ($mediaId == 0) {
        $query = "INSERT INTO EventMedia (event_id, type, media_format, file_path, title, description) 
                  VALUES (?, 'recent', 'photo', ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('isss', $eventId, $filePath, $eventTitle, $eventDescription);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['file_path'] = $filePath;
            $response['media_id'] = $stmt->insert_id; 
        } else {
            $response['error'] = 'Failed to save the data.';
        }
    } else {
        if ($filePath) {
            $query = "UPDATE EventMedia SET file_path = ?, title = ?, description = ? WHERE media_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('sssi', $filePath, $eventTitle, $eventDescription, $mediaId);
        } else {
            
            $query = "UPDATE EventMedia SET title = ?, description = ? WHERE media_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('ssi', $eventTitle, $eventDescription, $mediaId);
        }
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['media_id'] = $mediaId; 
            $response['file_path'] = $filePath; 
        } else {
            $response['error'] = 'Failed to update the data.';
        }
    }
    $stmt->close();
    $conn->close();
    echo json_encode($response);
}
?>
