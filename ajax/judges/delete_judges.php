<?php
include '../db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $judge_id = intval($_POST['id']); 

    $query = "DELETE FROM Judges WHERE judge_id = ?";
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $judge_id);
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(["success" => true, "message" => "Judge deleted successfully."]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to delete judge."]);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(["success" => false, "message" => "Query preparation failed."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid request."]);
}

mysqli_close($conn);
?>
