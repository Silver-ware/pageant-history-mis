<?php
include '../db_connection.php';

if (isset($_POST['existing-judge']) && !empty($_POST['existing-judge'])) {
    $judgeId = intval($_POST['existing-judge']); 
    $name = $_POST['name'];
    $event_id = $_POST['event_id'];
    $qualification = $_POST['qualification'];
    $status = $_POST['status'];
    
    $query = "UPDATE Judges SET name = ?, event_id = ?, qualification = ?, status = ? WHERE judge_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssi", $name, $event_id, $qualification, $status, $judgeId);
    $stmt->execute();
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $file = $_FILES['image'];
        $filePath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . basename($file['name']);
        $filePath = str_replace(DIRECTORY_SEPARATOR, "/", $filePath);
        move_uploaded_file($file['tmp_name'], $filePath);
        
        $queryMultimedia = "INSERT INTO Multimedia (judge_id, type, file_path) VALUES (?, ?, ?)";
        $stmtMultimedia = $conn->prepare($queryMultimedia);
        $stmtMultimedia->bind_param("iss", $judgeId, $file['type'], $filePath);
        $stmtMultimedia->execute();
    }

    
    echo json_encode([
        'success' => true,
        'message' => 'Judge updated successfully.'
    ]);

    $stmt->close();
    $conn->close();
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request or missing judge_id.'
    ]);
}
?>
