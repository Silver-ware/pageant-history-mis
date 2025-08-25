<?php
include('db_connection.php');

if (isset($_GET['event_id'])) {
    $eventId = intval($_GET['event_id']);
    
    $query = "
        SELECT c.contestant_id, c.name, 
               IFNULL(m.contestant_id, 0) AS has_media 
        FROM Contestants c
        LEFT JOIN Multimedia m ON c.contestant_id = m.contestant_id AND m.event_id = ?
        WHERE c.event_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $eventId, $eventId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        
        $disabledClass = ($row['has_media'] != 0) ? 'select-none has-image bg-green-300' : '';
        echo "<li data-id='{$row['contestant_id']}' class='contestant-item cursor-pointer p-2 border rounded hover:bg-blue-600 hover:text-white {$disabledClass}'>
                {$row['name']}
              </li>";
    }

    $stmt->close();
}
$conn->close();
?>
