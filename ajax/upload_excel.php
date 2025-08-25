<?php
require_once 'db_connection.php'; 
require 'vendor/autoload.php'; 

use PhpOffice\PhpSpreadsheet\IOFactory;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['excelFile']) && isset($_POST['event_id'])) {
    $file = $_FILES['excelFile'];
    $eventId = intval($_POST['event_id']); 

    $allowedExtensions = ['xls', 'xlsx'];
    $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);

    if (!in_array($fileExtension, $allowedExtensions)) {
        echo "Invalid file type. Please upload an Excel file.";
        exit;
    }

    $eventQuery = "SELECT COUNT(*) as count FROM Events WHERE event_id = $eventId";
    $eventResult = mysqli_query($conn, $eventQuery);
    $eventRow = mysqli_fetch_assoc($eventResult);

    if (!$eventRow || $eventRow['count'] == 0) {
        echo "Invalid event ID.";
        exit;
    }

    try {
        $spreadsheet = IOFactory::load($file['tmp_name']);
        $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $insertCount = 0;
        
        foreach ($sheetData as $index => $row) {
            if ($index === 1) continue;

            $house = mysqli_real_escape_string($conn, $row['A']); 
            $level = mysqli_real_escape_string($conn, $row['B']); 
            $name = mysqli_real_escape_string($conn, $row['C']); 
            $category = mysqli_real_escape_string($conn, $row['D']); 
            
            $query = "INSERT INTO Contestants (event_id, category, level, house, name) 
                      VALUES ($eventId, '$category', '$level', '$house', '$name')";
            if (mysqli_query($conn, $query)) {
                $insertCount++;
            } else {
                echo "Error inserting row: " . mysqli_error($conn);
            }
        }

        echo "$insertCount rows successfully added to the database.";
    } catch (Exception $e) {
        echo "Error loading file: " . $e->getMessage();
    }
} else {
    echo "No file uploaded or event ID missing. " . $_POST['event_id'];
}
?>
