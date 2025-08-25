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
    <title>Edit Contestant/Event Data</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.1/xlsx.full.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
    <link rel="stylesheet" href="styles/setup.css?v=<?php echo time();?>">
    <style>
        .back-to-home{
            position: fixed;
            top: 20px;
            left: 20px;
            border: 2px solid crimson;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            background-color: crimson;
            color: white;
            font-weight: bolder;
            transition: all 250ms ease-in-out;
            z-index: 50;
        }
        .back-to-home i{
          margin-right: 5px;
        }
        .back-to-home:hover{
            background-color: white;
            color: crimson
        }
    </style>
</head>
<body class="text-gray-800 h-screen w-full flex items-center" style="background: linear-gradient(135deg, rgb(233, 244, 245), #3C9B9F);">
    <a href="index.php" class="back-to-home"><i class="fas fa-home"></i>Back to Home</a>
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
                        <strong>Note:</strong> Deletion/Editing of saved events is managed in the next section/step.
                    </p>
                </div>
            </div>
        </div>



        <div id="step-2" class="step hidden px-6 bg-white py-4 rounded-x-lg mx-4 mb-4">
            <ul id="eventTabs" class="flex space-x-2 border-b overflow-x-scroll">
                <!-- Tabs are added based on the Events Added -->
            </ul>
            <div class="mt-6 p-4 border-l-4 border-yellow-500 bg-yellow-50 rounded">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-yellow-500 mr-3 text-xl"></i>
                    <p class="text-gray-700">
                        <span>If you want to <strong>edit</strong> the event or contestant details, just double-click on the event tab or contestant name respectively.</span>
                    </p>
                </div>
            </div>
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
            <div class="mt-6 p-4 border-l-4 border-yellow-500 bg-yellow-50 rounded mb-2">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-yellow-500 mr-3 text-xl"></i>
                    <p class="text-gray-700">
                        <span>If you want to <strong>edit</strong> the awards of a contestant just double click the awards of the contestant,
                         just make sure to add a comma if you want to update more awards.</span>
                    </p>
                </div>
            </div>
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

    <div id="update-event-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-20">
        <div class="w-full h-screen flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-lg w-1/3 p-6">
                <h3 class="text-lg font-semibold text-gray-800">Edit Event</h3>
                
                <!-- Form to edit event details -->
                <form id="update-event-form" method="POST">
                    <div class="mb-4">
                        <label for="event-theme" class="block text-gray-700">Event Name/Theme:</label>
                        <input type="text" id="event-theme" name="event-theme" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded" required>
                    </div>
                    <div class="mb-4">
                        <label for="event-date" class="block text-gray-700">Event Date:</label>
                        <input type="date" id="event-date" name="event-date" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded" required>
                    </div>
                    <div class="mb-4">
                        <label for="event-description" class="block text-gray-700">Description:</label>
                        <textarea id="event-description" name="event-description" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded" required></textarea>
                    </div>

                    <div class="mt-4 flex justify-end space-x-2">
                        <!-- Cancel Button with Icon -->
                        <button type="button" id="modal-close" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 flex items-center">
                            <i class="fas fa-times mr-2"></i> Cancel
                        </button>
                        <!-- Submit Button with Icon -->
                        <button type="submit" id="modal-submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 flex items-center">
                            <i class="fas fa-check mr-2"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>   
        </div>
        
    </div>


    <script>
        $(document).ready(function () {
            
            $(document).on('dblclick', '.tab-link', function () {
                const eventId = $(this).data('id');
                
                
                $.ajax({
                    url: 'ajax/fetch_event_data.php', 
                    type: 'GET',
                    data: { event_id: eventId },
                    success: function (response) {
                        const eventData = JSON.parse(response);

                        
                        $('#event-theme').val(eventData.theme);
                        $('#event-date').val(eventData.date);
                        $('#event-description').val(eventData.description);
                        
                        
                        $('#update-event-modal').fadeIn();
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching event data:', error);
                    }
                });
            });

            
            $('#modal-close').click(function () {
                $('#update-event-modal').fadeOut();
            });

            
            $('#update-event-form').submit(function (e) {
                e.preventDefault(); 

                const eventId = $('.tab-link.active').data('id'); 
                const updatedData = {
                    event_id: eventId,
                    theme: $('#event-theme').val(),
                    date: $('#event-date').val(),
                    description: $('#event-description').val()
                };

                
                $.ajax({
                    url: 'ajax/update_event.php', 
                    type: 'POST',
                    data: updatedData,
                    success: function (response) {
                        
                        if (response === 'success') {
                            $('.tab-link.active').text(updatedData.theme); 
                            $('#update-event-modal').fadeOut(); 
                            SwalCustom.fire('Updated', 'Event Details Updated Succesfully!', 'success');
                        } else {
                            alert('Failed to update event. Please try again.');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error updating event:', error);
                    }
                });
            });
        });
    </script>

    <!-- Modal for Contestant Edit -->
    <div id="edit-contestant-modal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-20">
        <div class="bg-white rounded-lg shadow-lg w-1/3 p-6">
            <h3 id="modal-title" class="text-lg font-semibold text-gray-800">Edit Contestant</h3>
            <form id="edit-contestant-form" action="" method="POST">
                <div>
                    <div class="mb-4">
                        <label for="name" class="block font-medium">Name:</label>
                        <input type="text" id="name" name="name" class="w-full p-2 border rounded" 
                            placeholder="Enter the contestant name." required>
                    </div>
                    <div class="mb-4">
                        <label for="category" class="block font-medium">Category:</label>
                        <select id="category" name="category" class="w-full p-2 border rounded" required>
                            <option value="" disabled selected>Select category</option>
                            <option value="Male/Mr.">Male/Mr.</option>
                            <option value="Female/Ms.">Female/Ms.</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="level" class="block font-medium">Level:</label>
                        <select id="level" name="level" class="w-full p-2 border rounded" required>
                            <option value="" disabled selected>Select level</option>
                            <option value="College">College</option>
                            <option value="SHS">SHS</option>
                        </select>
                    </div>
                    <div>
                        <label for="house" class="block font-medium">House:</label>
                        <select id="house" name="house" class="w-full p-2 border rounded" required>
                            <option value="" disabled selected>Select house</option>
                            <option value="Vierrdy">Vierrdy</option>
                            <option value="Roxxo">Roxxo</option>
                            <option value="Cahel">Cahel</option>
                            <option value="Giallio">Giallio</option>
                            <option value="Azul">Azul</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4 flex justify-end space-x-2">
                    <button type="button" id="modal-cancel-con" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Cancel</button>
                    <button type="button" id="modal-delete-con" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                    <button type="submit" id="modal-confirm" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Update Changes</button>
                </div>
            </form>
        </div>
    </div>


<script>
$(document).ready(function() {
    
    $(document).on('dblclick', '.contestant-item', function() {
        var contestantId = $(this).data('id'); 
        openContestantEditModal(contestantId); 
    });

    
    function openContestantEditModal(contestantId) {
        console.log("Asdassadasd");
        $.ajax({
            url: 'ajax/get_contestant_data.php', 
            type: 'GET',
            data: { contestant_id: contestantId },
            success: function(response) {
                const contestant = JSON.parse(response);
                
                $('#edit-contestant-form #name').val(contestant.name);
                $('#edit-contestant-form #category').val(contestant.category);
                $('#edit-contestant-form #level').val(contestant.level);
                $('#edit-contestant-form #house').val(contestant.house);

                
                $('#edit-contestant-modal').removeClass('hidden');
            },
            error: function(xhr, status, error) {
                console.error("Error fetching contestant data:", error);
            }
        });
    }

    
    $('#edit-contestant-form').on('submit', function(e) {
        e.preventDefault(); 

        const contestantId = $('.tab-content:not(.hidden)').find('.contestant-item.bg-blue-900').data('id'); 
        console.log(contestantId);
        const formData = {
            name: $('#edit-contestant-form #name').val(),
            category: $('#edit-contestant-form #category').val(),
            level: $('#edit-contestant-form #level').val(),
            house: $('#edit-contestant-form #house').val(),
            contestant_id: contestantId
        };
        console.log(formData);

        
        $.ajax({
            url: 'ajax/update_contestant.php', 
            type: 'POST',
            data: formData,
            success: function(response) {
                const updatedContestant = JSON.parse(response);
                console.log(updatedContestant);

                
                $('.contestant-item[data-id="' + updatedContestant.contestant_id + '"]').text(updatedContestant.name);

                
                $('#edit-contestant-modal').addClass('hidden');
                SwalCustom.fire('Updated', 'Contestant Details Updated Succesfully!', 'success');
            },
            error: function(xhr, status, error) {
                console.error("Error updating contestant data:", error);
            }
        });
    });

    
    $('#modal-cancel-con').click(function() {
        $('#edit-contestant-modal').addClass('hidden'); 
    });

    $(document).on('click', '#modal-delete-con', function () {
        const contestantId = $('.tab-content:not(.hidden)').find('.contestant-item.bg-blue-900').data('id'); 

        if (!contestantId) {
            alert('Contestant ID is missing.');
            return;
        }

        
        showModal(
            'Delete Contestant',
            'Are you sure you want to permanently delete this contestant?',
            function () {
                
                $.ajax({
                    url: 'ajax/delete_contestant.php',
                    type: 'POST',
                    data: { contestant_id: contestantId },
                    success: function (response) {
                        try {
                            const data = JSON.parse(response);

                            if (data.success) {
                                const parentList = $('.tab-content:not(.hidden)').find('.contestant-item.bg-blue-900').parent();
                                parentList.closest('.excel-result-form').siblings('.original-form').find('#excelForm').removeClass('hidden');
                                
                                $('.contestant-item[data-id="' + contestantId + '"]').remove();

                                SwalCustom.fire('Deleted', 'Contestant Deleted Succesfully!', 'success');
                                $('#edit-contestant-modal').addClass('hidden');

                                checkContestantList(parentList);
                            } else {
                                alert(data.error || 'Failed to delete the contestant.');
                            }
                        } catch (error) {
                            console.log(error);
                            alert('Invalid response from the server.', error);
                        }
                    },
                    error: function () {
                        alert('An error occurred while deleting the contestant.');
                    }
                });
            }
        );
    });

    
    $(document).on('dblclick', '.award-cell', function() {
        var currentAwards = $(this).text().trim(); 
        $(this).html('<input type="text" class="edit-award-input" value="' + currentAwards + '">'); 

        
        $(this).find('input').focus();
    });

    
    $(document).on('keypress', '.edit-award-input', function(e) {
        const input = $(this);
        console.log('mmmmmm: ', input);
        if (e.which === 13) { 

            var newAwards = $(this).val();
            var contestantId = $(this).closest('tr').data('contestant-id');

            
            var awardsArray = newAwards.split(',').map(function(item) {
                return item.trim(); 
            });

            
            $.ajax({
                url: 'ajax/update_awards.php', 
                method: 'POST',
                data: {
                    contestant_id: contestantId,
                    awards: awardsArray 
                },
                success: function(response) {
                    console.log("yehey");
                    
                    SwalCustom.fire('Update Succes', 'Awards updated successfuly.', 'success');

                    
                    
                    input.closest('td').html('<i class="fas fa-trophy text-yellow-500 mr-2"></i>' + awardsArray.join(', '));
                },
                error: function() {
                    SwalCustom.fire('Error', 'Unable to update reward.', 'error');
                }
            });
        }
    });

    
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.award-cell').length) {
            
            var $cell = $('.award-cell').find('input');
            if ($cell.length > 0) {
                var originalAwards = $cell.closest('.award-cell').data('awards'); 
                $cell.closest('.award-cell').html('<i class="fas fa-trophy text-yellow-500 mr-2"></i>' + originalAwards);
            }
        }
    });

});

</script>

    <script src="scripts/setup.js?v=<?php echo time();?>"></script>
</body>
</html>
