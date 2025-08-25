<?php
include '../db_connection.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $judgeId = intval($_GET['id']); 

    $query = "
        SELECT judges.*, multimedia.file_path
        FROM Judges
        LEFT JOIN Multimedia ON multimedia.judge_id = judges.judge_id
        WHERE judges.judge_id = ?
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $judgeId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $judge = $result->fetch_assoc();
        
        echo json_encode([
            "success" => true,
            "data" => $judge,
            "image" => $judge['file_path'] 
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Judge not found."
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);
}

$conn->close();
?>
