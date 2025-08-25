<?php
include('db_connection.php');

$sql = "SELECT * FROM Events ORDER BY year DESC";
$result = $conn->query($sql);
$events = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events[$row['event_id']] = $row;
    }
}

$sql = "SELECT c.*, e.theme, e.year as event_year, 
               GROUP_CONCAT(a.name SEPARATOR ', ') AS awards 
        FROM Contestants c 
        INNER JOIN Events e ON c.event_id = e.event_id
        LEFT JOIN Awards a ON c.contestant_id = a.recipient
        GROUP BY c.contestant_id
        ORDER BY e.year DESC";
$result = $conn->query($sql);

$contestants_by_event = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $contestants_by_event[$row['event_id']][] = $row;
    }
}

foreach ($contestants_by_event as $event_id => &$contestants) {
    usort($contestants, function($a, $b) {
        return strcmp($a['name'], $b['name']);
    });
}
unset($contestants); 

foreach ($contestants_by_event as $event_id => $contestants) {
    $theme = htmlspecialchars($events[$event_id]['theme']);
    echo "<div class='event-container w-[80%] border mb-4 rounded shadow'>";
    echo "<h3 class='event-title bg-gray-800 text-white p-3 cursor-pointer'>" . $theme . " Contestants</h3>";
    echo "<div class='contestants hidden px-4 py-2'>"; 
    echo "<table class='w-full table-auto border-collapse'>";
    echo "<thead class='bg-gray-200'>";
    echo "<tr>";
    echo "<th class='w-1/4 px-4 py-2 text-center font-bold text-gray-700'>Name</th>";
    echo "<th class='w-1/4 px-4 py-2 text-center font-bold text-gray-700'>Category</th>";
    echo "<th class='w-1/4 px-4 py-2 text-center font-bold text-gray-700'>Awards</th>";
    echo "<th class='w-1/4 px-4 py-2 text-center font-bold text-gray-700'>Action</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";
    foreach ($contestants as $contestant) {
        $awards = $contestant['awards'] ? htmlspecialchars($contestant['awards']) : 'None';
        $gender = $contestant['category']; 
        $eventYear = htmlspecialchars($contestant['event_year']);
        
        $options = [];
        if (strpos($gender, 'Male') !== false) {  
            $options = [
                "Mr. ACLC " . $eventYear,
                "1st Place - Male",
                "2nd Place - Male",
                "3rd Place - Male",
            ];
        } elseif (strpos($gender, 'Female') !== false) {  
            $options = [
                "Ms. ACLC " . $eventYear,
                "1st Place - Female",
                "2nd Place - Female",
                "3rd Place - Female",
            ];
        }
        
        $options[] = "Custom Award";

        echo "<tr class='border-b hover:bg-gray-100' data-contestant-id='" . $contestant['contestant_id'] . "'>";
        echo "<td class='text-center px-4 py-2 text-gray-800'><i class='fas fa-user text-blue-500 mr-2'></i>" . htmlspecialchars($contestant['name']) . "</td>";
        echo "<td class='text-center px-4 py-2 text-gray-800'><i class='fas fa-tags text-green-500 mr-2'></i>" . htmlspecialchars($contestant['category']) . "</td>";
        echo "<td class='text-center px-4 py-2 text-gray-800 award-cell' data-awards='" . $awards . "'><i class='fas fa-trophy text-yellow-500 mr-2'></i>" . $awards . "</td>";
        echo "<td class='text-center px-4 py-2 flex flex-col gap-1'>";
        echo "<button class='show-award-btn bg-blue-500 text-white px-4 py-2 rounded-full hover:bg-blue-600'><i class='fas fa-trophy'></i></button>";
        
        
        echo "<select name='award' class='hidden w-full p-2 border border-blue-700 rounded mr-2'>";
        echo "<option selected disabled value=''>Select an award. </option>";
        foreach ($options as $option) {
            echo "<option value='" . htmlspecialchars($option) . "'>" . htmlspecialchars($option) . "</option>";
        }
        echo "</select>";
        echo "<input type='text' name='award' class='hidden w-full p-2 border border-blue-700 rounded mr-2' placeholder='Enter custom award'>";

        echo "<button class='add-award-btn hidden bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600' data-contestant-id='" . $contestant['contestant_id'] . "'><i class='fas fa-trophy mr-2'></i> Add Award</button>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
    echo "</div>";
    echo "</div>";
}
?>
