<?php
$mysqli = new mysqli("localhost", "username", "password", "database");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$judge_id = $_POST['judge_id'];
$name = $mysqli->real_escape_string($_POST['name']);
$event_id = $mysqli->real_escape_string($_POST['event_id']);
$qualification = $mysqli->real_escape_string($_POST['qualification']);
$status = $mysqli->real_escape_string($_POST['status']);

if ($judge_id) {
    $mysqli->query("UPDATE Judges SET name='$name', event_id='$event_id', qualification='$qualification', status='$status' WHERE judge_id=$judge_id");
} else {
    $mysqli->query("INSERT INTO Judges (name, event_id, qualification, status) VALUES ('$name', '$event_id', '$qualification', '$status')");
}
echo "Success";
