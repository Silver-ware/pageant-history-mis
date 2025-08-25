<?php
include '../db_connection.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventId = isset($_POST['event_id']) ? intval($_POST['event_id']) : null;
    if (!$eventId) {
        echo json_encode(['error' => 'Event ID is required.']);
        exit;
    }
    foreach ($_FILES as $key => $file) {
        if (strpos($key, '-file') !== false) {
            $formId = str_replace('-file', '', $key);
            $filePath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . basename($file['name']);
            $filePath = str_replace(DIRECTORY_SEPARATOR, "/", $filePath);
            if (move_uploaded_file($file['tmp_name'], $filePath)) {
                $titleKey = $formId . '-title';
                $descriptionKey = $formId . '-description';
                $title = isset($_POST[$titleKey]) ? mysqli_real_escape_string($conn, $_POST[$titleKey]) : null;
                $description = isset($_POST[$descriptionKey]) ? mysqli_real_escape_string($conn, $_POST[$descriptionKey]) : null;
                $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
                $mediaFormat = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']) ? 'photo' : 'video';
                $query = "INSERT INTO EventMedia (event_id, type, media_format, file_path, title, description)
                          VALUES ('$eventId', 'gallery', '$mediaFormat', '$filePath', '$title', '$description')";

                if (!mysqli_query($conn, $query)) {
                    echo json_encode(['error' => 'Failed to save media: ' . mysqli_error($conn)]);
                    exit;
                }
            } else {
                echo json_encode(['error' => 'Failed to upload file: ' . $file['name']]);
                exit;
            }
        }
    }
    
    mysqli_close($conn);

    echo json_encode(['success' => 'All media uploaded successfully.', 'event_id' => $eventId]);
}
?>
