<?php
include '../db_connection.php';

$name = $_POST['name'];
$event_id = $_POST['event_id'];
$qualification = $_POST['qualification'];
$status = $_POST['status'];


if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['image'];
    $filePath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . basename($file['name']);
    $filePath = str_replace(DIRECTORY_SEPARATOR, "/", $filePath);
    
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        $query = "INSERT INTO judges (name, event_id, qualification, status) VALUES ('$name', '$event_id', '$qualification', '$status')";
        if ($conn->query($query)) {
            $judgeId = $conn->insert_id; 
            
            $multimediaQuery = "INSERT INTO multimedia (event_id, judge_id, type, file_path) 
                                VALUES ('$event_id', '$judgeId', 'image', '$filePath')";
            if ($conn->query($multimediaQuery)) {
                echo "Success";
            } else {
                echo "Error saving multimedia: " . $conn->error;
            }
        } else {
            echo "Error saving judge: " . $conn->error;
        }
    } else {
        echo "Error uploading the image file.";
    }
} else {
    $query = "INSERT INTO judges (name, event_id, qualification, status) VALUES ('$name', '$event_id', '$qualification', '$status')";
    if ($conn->query($query)) {
        echo "Success";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
