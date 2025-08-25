<?php
session_start();
include('db_connection.php');

if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $year = isset($_POST['year']) ? intval($_POST['year']) : 0;
    $theme = isset($_POST['theme']) ? mysqli_real_escape_string($conn, $_POST['theme']) : '';
    $date = isset($_POST['date']) ? mysqli_real_escape_string($conn, $_POST['date']) : '';
    $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, $_POST['description']) : '';
    if (empty($year) || empty($theme) || empty($date)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
        exit();
    }
    
    $sql = "INSERT INTO Events (year, theme, date, description) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('isss', $year, $theme, $date, $description); 
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Event added successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add event.']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
