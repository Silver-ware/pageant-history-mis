<?php
session_start();
include('db_connection.php');

if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$events = [];
$sql = "SELECT * FROM Events ORDER BY year DESC";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 text-gray-800">

<div class="container mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg">
    <div id="step-1" class="step">
        <h2 class="text-2xl font-bold mb-4">Add Events</h2>
        <form id="eventForm">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="year" class="block font-medium">Year</label>
                    <input type="number" id="year" name="year" class="w-full p-2 border rounded" required>
                </div>
                <div>
                    <label for="theme" class="block font-medium">Theme</label>
                    <input type="text" id="theme" name="theme" class="w-full p-2 border rounded" required>
                </div>
                <div>
                    <label for="date" class="block font-medium">Date</label>
                    <input type="date" id="date" name="date" class="w-full p-2 border rounded" required>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Add Event</button>
                <button id="to-contestants" type="button" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Next</button>
            </div>
        </form>
    </div>

    <div id="step-2" class="step hidden">
        <h2 class="text-2xl font-bold mb-4">Manage Contestants</h2>
        <ul id="eventTabs" class="flex space-x-4 border-b">
            <?php foreach ($events as $event): ?>
                <li>
                    <button class="tab-link text-blue-500 px-3 py-2 hover:bg-gray-100" data-id="<?= $event['event_id'] ?>">
                        <?= htmlspecialchars($event['theme']) ?>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>
        <div id="contestantForm" class="mt-4">
            <form>
                <div>
                    <label for="contestantName" class="block font-medium">Name</label>
                    <input type="text" id="contestantName" class="w-full p-2 border rounded" required>
                </div>
                <div class="mt-4">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Add Contestant</button>
                </div>
            </form>
        </div>
        <button id="to-awards" class="mt-4 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Next</button>
    </div>

    <div id="step-3" class="step hidden">
        <h2 class="text-2xl font-bold mb-4">Add Awards</h2>
        <form id="awardForm">
            <div>
                <label for="awardName" class="block font-medium">Award Name</label>
                <input type="text" id="awardName" class="w-full p-2 border rounded" required>
            </div>
            <div class="mt-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Add Award</button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    
    $('#to-contestants').click(function() {
        $('#step-1').addClass('hidden');
        $('#step-2').removeClass('hidden');
    });

    $('#to-awards').click(function() {
        $('#step-2').addClass('hidden');
        $('#step-3').removeClass('hidden');
    });

    
    $('#eventForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: 'add_event.php',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                Swal.fire('Success', 'Event added successfully!', 'success');
                location.reload();
            },
            error: function() {
                Swal.fire('Error', 'Unable to add event.', 'error');
            }
        });
    });

    $('#awardForm').on('submit', function(e) {
        e.preventDefault();
        
    });
});
</script>

</body>
</html>