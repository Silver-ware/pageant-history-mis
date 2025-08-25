<?php
session_start();
include('db_connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_id = $_POST['event_id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $level = $_POST['level'];
    $house = $_POST['house'];
    $image = isset($_FILES['image']) ? $_FILES['image'] : null;

    $conn->begin_transaction();

    try {
        $sql = "INSERT INTO Contestants (event_id, name, category, level, house) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Failed to prepare statement: " . $conn->error);
        }
        $stmt->bind_param("issss", $event_id, $name, $category, $level, $house);
        $stmt->execute();
        $contestant_id = $stmt->insert_id;

        if ($image && $image['error'] === UPLOAD_ERR_OK) {
            $targetDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR;
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true); 
            }
            $fileName = uniqid() . "-" . basename($image['name']);
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($image['tmp_name'], $targetFile)) {
                $mediaSql = "INSERT INTO Multimedia (event_id, contestant_id, type, file_path) VALUES (?, ?, ?, ?)";
                $mediaStmt = $conn->prepare($mediaSql);
                if (!$mediaStmt) {
                    throw new Exception("Failed to prepare media statement: " . $conn->error);
                }
                $mediaType = 'image';
                $mediaStmt->bind_param("iiss", $event_id, $contestant_id, $mediaType, $targetFile);
                $mediaStmt->execute();
                $mediaStmt->close();
            } else {
                throw new Exception("Failed to upload the image.");
            }
        }

        $conn->commit();
        echo "Contestant added successfully!";
    } catch (Exception $e) {
        $conn->rollback();
        echo "Error adding contestant: " . $e->getMessage();
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
        $conn->close();
    }
}
?>
