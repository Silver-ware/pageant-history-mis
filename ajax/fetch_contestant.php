<?php
include 'db_connection.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode(['error' => 'No contestant ID provided.']);
    exit;
}

$query = "SELECT * FROM Contestants WHERE contestant_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$contestant = $result->fetch_assoc();

if (!$contestant) {
    echo json_encode(['error' => 'Contestant not found.']);
    exit;
}

$awards_query = "SELECT name FROM Awards WHERE recipient = ?";
$awards_stmt = $conn->prepare($awards_query);
$awards_stmt->bind_param("i", $id);
$awards_stmt->execute();
$awards_result = $awards_stmt->get_result();
$awards = [];
while ($award = $awards_result->fetch_assoc()) {
    $awards[] = $award['name'];
}

$year_query = "
    SELECT MIN(Events.year) as year_first_joined 
    FROM Contestants 
    JOIN Events ON Contestants.event_id = Events.event_id 
    WHERE Contestants.name = ?";
$year_stmt = $conn->prepare($year_query);
$year_stmt->bind_param("s", $contestant['name']);
$year_stmt->execute();
$year_result = $year_stmt->get_result();
$year_first_joined = $year_result->fetch_assoc()['year_first_joined'];

$appearance_query = "
    SELECT COUNT(*) as appearances 
    FROM Contestants 
    WHERE name = ?";
$appearance_stmt = $conn->prepare($appearance_query);
$appearance_stmt->bind_param("s", $contestant['name']);
$appearance_stmt->execute();
$appearance_result = $appearance_stmt->get_result();
$number_of_appearances = $appearance_result->fetch_assoc()['appearances'];

$media_query = "SELECT file_path FROM Multimedia WHERE contestant_id = ? LIMIT 1";
$media_stmt = $conn->prepare($media_query);
$media_stmt->bind_param("i", $id);
$media_stmt->execute();
$media_result = $media_stmt->get_result();
$media = $media_result->fetch_assoc();

$image_path = $media ? 'uploads/' . basename($media['file_path']) : null;

echo json_encode([
    'name' => $contestant['name'],
    'house' => $contestant['house'],
    'category' => $contestant['category'],
    'year_first_joined' => $year_first_joined ?: 'N/A',
    'number_of_appearances' => $number_of_appearances ?: 0,
    'awards' => $awards ?: [],
    'image' => $image_path
]);
