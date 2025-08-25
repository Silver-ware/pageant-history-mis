<?php
session_start();
include('db_connection.php');

if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.1/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
    <link rel="stylesheet" href="styles/setup.css?v=<?php echo time();?>">
</head>
<body class="text-gray-800 h-screen w-full flex items-center" style="background: linear-gradient(135deg, rgb(233, 244, 245), #3C9B9F);">
    <div class="container mx-auto mt-[-200px] bg-white bg-opacity-50 rounded-lg shadow-lg">
        <!-- Step Progress Tracker -->
        <div class="sticky top-0 py-6 flex justify-between items-center z-10" style="background: linear-gradient(135deg, rgb(233, 244, 245), #3C9B9F);">
            <div class="w-full flex items-center">
                <div class="flex-1 text-center flex items-center justify-center gap-2">
                    <div id="progress-step-1" class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <p class="text-base mt-2 font-bold">Add Events</p>
                </div>
                <div class="flex-1 border-t-4 border-solid border-blue-300"></div>
                <div class="flex-1 text-center flex items-center justify-center gap-2">
                    <div id="progress-step-2" class="w-10 h-10 bg-gray-300 text-white rounded-full flex items-center justify-center">
                        <i class="fas fa-users"></i>
                    </div>
                    <p class="text-base mt-2 font-bold">Edit Contestants</p>
                </div>
                <div class="flex-1 border-t-4 border-solid border-blue-300"></div>
                <div class="flex-1 text-center flex items-center justify-center gap-2">
                    <div id="progress-step-3" class="w-10 h-10 bg-gray-300 text-white rounded-full flex items-center justify-center">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <p class="text-base mt-2 font-bold">Edit Awards</p>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const currentYear = new Date().getFullYear();
                const currentDate = new Date().toISOString().split('T')[0];

                document.getElementById('year').setAttribute('max', currentYear);
                document.getElementById('date').setAttribute('max', currentDate);
            });
        </script>
        <!-- Step 1: Add Events -->
        <div id="step-1" class="step px-6 bg-white py-4 rounded-lg m-4">
            <h2 class="text-2xl font-bold mb-4 flex items-center">
                <i class="fas fa-calendar-alt mr-2 text-blue-500"></i>Add Events
            </h2>
            <form id="eventForm">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="year" class="block font-medium">Year:</label>
                        <input type="number" id="year" name="year" 
                            class="w-full p-2 border rounded" 
                            required 
                            min="1900" 
                            max="{{currentYear}}"
                            placeholder="Enter the event year.">
                    </div>
                    <div>
                        <label for="theme" class="block font-medium">Name/Theme:</label>
                        <input type="text" id="theme" name="theme" class="w-full p-2 border rounded"
                            placeholder="Enter the event name/theme." required>
                    </div>
                    <div>
                        <label for="date" class="block font-medium">Date:</label>
                        <input type="date" id="date" name="date" 
                            class="w-full p-2 border rounded" 
                            required 
                            max="{{currentDate}}">
                    </div>
                </div>
                <div class="mt-4">
                    <label for="description" class="block font-medium">Description:</label>
                    <textarea id="description" name="description" rows="4" class="w-full p-2 border rounded"
                        placeholder="Enter a breif description of the event."></textarea>
                </div>
                <div class="mt-4 flex justify-between">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded flex items-center">
                        <i class="fas fa-plus mr-2"></i>Add Event
                    </button>
                    <button id="to-contestants" type="button" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded flex items-center">
                        <i class="fas fa-arrow-right mr-2"></i>Next
                    </button>
                </div>
            </form>
            <!-- Note Section -->
            <div class="mt-6 p-4 border-l-4 border-yellow-500 bg-yellow-50 rounded">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-yellow-500 mr-3 text-xl"></i>
                    <p class="text-gray-700">
                        <strong>Note:</strong> Deletion of saved events is managed in the next section/step.
                    </p>
                </div>
            </div>
        </div>



        <div id="step-2" class="step hidden px-6 bg-white py-4 rounded-x-lg mx-4 mb-4">
            <ul id="eventTabs" class="flex space-x-2 border-b overflow-x-scroll">
                <!-- Tabs are added based on the Events Added -->
            </ul>
            <div id="tabContent" class="mt-4 bg-white border rounded p-4 flex flex-col">
                <!-- Tab-specific content will be dynamically loaded here -->
            </div>
            <div class="mt-4 flex justify-between">
                <button id="to-events" class="bg-red-700 hover:bg-red-900 text-white px-4 py-2 rounded flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>Back
                </button>
                <button id="show-form" class="hidden bg-yellow-700 hover:bg-yellow-900 text-white px-4 py-2 rounded flex items-center">
                    <i class="fas fa-plus mr-2"></i>Add Individual Data
                </button>
                <button id="add-contestant" type="submit" class="h-max bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded flex items-center">
                    <i class="fas fa-plus mr-2"></i>Add Contestant
                </button>
                <button id="to-awards" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded flex items-center">
                    <i class="fas fa-arrow-right mr-2"></i>Next
                </button>
            </div>
        </div>
        
        <!-- Step 3: Add Awards -->
        <div id="step-3" class="step hidden px-6 bg-white py-4 rounded-lg m-4">
            <div class="addRewards mb-4 flex items-center flex-col">
            </div>
            <div class="sticky-footer flex justify-between pointer-events-none">
                <button id="backto-contestants" class="basis-[30%] bg-red-700 hover:bg-red-900 text-white px-4 py-2 rounded flex items-center pointer-events-auto">
                    <i class="fas fa-arrow-left mr-2"></i>Back
                </button>
                <a id="finish" href="index.php" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded flex items-center pointer-events-auto">
                    <i class="fas fa-arrow-right mr-2"></i> Finished
                </a>
            </div>
        </div>
    </div>
    
    <!-- Reusable Modal -->
    <div id="confirmation-modal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-50">
        <div class="bg-white rounded-lg shadow-lg w-1/3 p-6">
            <h3 id="modal-title" class="text-lg font-semibold text-gray-800">Confirmation</h3>
            <p id="modal-message" class="mt-2 text-gray-600">Are you sure you want to proceed?</p>
            <div class="mt-4 flex justify-end space-x-2">
            <button id="modal-cancel" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Cancel</button>
            <button id="modal-confirm" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Confirm</button>
            </div>
        </div>
    </div>

    <script src="scripts/setup.js?v=<?php echo time();?>"></script>
</body>
</html>
