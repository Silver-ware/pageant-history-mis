<?php
include('db_connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contestantId = intval($_POST['contestant_id']);
    $eventId = intval($_POST['event_id']); 
    $image = isset($_FILES['image']) ? $_FILES['image'] : null;

    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $targetDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR;
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true); 
        }
        $fileName = uniqid() . "-" . basename($image['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($image['tmp_name'], $targetFile)) {
            $mediaType = 'image';
            $query = "INSERT INTO Multimedia (event_id, contestant_id, type, file_path) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("iiss", $eventId, $contestantId, $mediaType, $targetFile); 
            $stmt->execute();
            $stmt->close();

            echo "Image uploaded successfully!";
        } else {
            echo "Failed to upload the image.";
        }
    } else {
        echo "No image uploaded or upload error.";
    }
}
?>
