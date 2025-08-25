<?php
session_start();
include('db_connection.php');


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contestant_id = $_POST['contestant_id'];
    $award_name = $_POST['award_name'];
    
    $sql = "INSERT INTO Awards (name, recipient) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $award_name, $contestant_id);
    if ($stmt->execute()) {
        echo "Award added successfully!";
    } else {
        echo "Error adding award: " . $conn->error;
    }
    $stmt->close();
}
?>
