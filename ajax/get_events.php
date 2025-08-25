<?php
include('db_connection.php');

$sql = "SELECT event_id, theme FROM Events";
$result = $conn->query($sql);

$events = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
}

foreach ($events as $index => $event) {
    echo '<li class="group flex items-center space-x-2 relative">';
    echo '<button class="tab-link w-max text-blue-600 font-bold pl-2 pr-5 py-2 hover:text-blue-900 transition-all ' . ($index == 0 ? ' active border-red-600 border-b-4' : '') . '" data-id="' . $event['event_id'] . '">';
    echo htmlspecialchars($event['theme']);
    echo '</button>';
    echo '<button class="delete-event-btn absolute right-0 opacity-0 group-hover:opacity-100 text-red-500 hover:text-red-700 transition duration-300" data-id="' . $event['event_id'] . '">';
    echo '<i class="fas fa-trash-alt"></i>';
    echo '</button>';
    echo '</li>';
}

$conn->close();
?>
