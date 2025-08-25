<?php
include('db_connection.php');

if (isset($_POST['contestant_id'])) {
    $contestantId = intval($_POST['contestant_id']);
    $name = $_POST['name'];
    $category = $_POST['category'];
    $level = $_POST['level'];
    $house = $_POST['house'];

    $query = "UPDATE Contestants SET name = ?, category = ?, level = ?, house = ? WHERE contestant_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssi", $name, $category, $level, $house, $contestantId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['contestant_id' => $contestantId, 'name' => $name, 'category' => $category, 'level' => $level, 'house' => $house]);
    } else {
        echo json_encode(['error' => 'Failed to update contestant']);
    }

    $stmt->close();
}
$conn->close();
?>
