<?php
include '../db_connection.php';

$query = "SELECT * FROM judges";
$result = $conn->query($query);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<div class='mb-2 border p-2 rounded-lg relative'>
            <p><strong>{$row['name']}</strong></p>
            <p>Event ID: {$row['event_id']}</p>
            <p>Qualification: {$row['qualification']}</p>
            <p>Status: {$row['status']}</p>
            <div class='absolute top-1 right-2'>
              <button class='edit-judge text-blue-500' data-id='{$row['judge_id']}'>✏️</button>
              <button class='delete-judge text-red-500' data-id='{$row['judge_id']}'>🗑️</button>
            </div>
          </div>";
  } 
} else {
    echo "<p>No judges found.</p>";
}
?>
