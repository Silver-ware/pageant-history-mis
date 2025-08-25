<!DOCTYPE html>
<?php 
session_start();

if (!isset($_SESSION['username']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Judges</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .sidebar {
            transition: transform 0.3s ease-in-out;
        }
        .sidebar.hidden {
            transform: translateX(-100%);
        }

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
<body class="h-screen w-full flex items-center justify-center" style="background: linear-gradient(135deg, rgb(233, 244, 245), #3C9B9F);">
    <a href="index.php" class="back-to-home"><i class="fas fa-home"></i>Back to Home</a>
    <div class="flex relative w-2/3 h-[70%] overflow-hidden">
        <!-- Sidebar -->
        <div id="sidebar" class="sidebar w-1/3 bg-white shadow-lg absolute h-full hidden overflow-y-scroll">
            <div class="flex sticky top-0 bg-white justify-between items-center border-b py-2 px-4 mb-4 z-20">
                <h2 class="text-lg font-bold text-blue-500"><i class="fa fa-list"></i> Existing Judges</h2>
                <button id="close-sidebar" class="text-red-500"><i class="fa fa-times"></i></button>
            </div>
            <div id="judges-list" class="h-auto p-4 ">
                <!-- Data from the database will be dynamically loaded here -->
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="w-full p-6 ml-auto flex-1 flex flex-col bg-white bg-opacity-50 rounded-lg">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-blue-500"><i class="fa fa-user-edit"></i> Add/Edit Judges</h1>
                <button id="toggle-sidebar" class="bg-blue-500 text-white px-4 py-2 rounded"><i class="fa fa-bars"></i> View Judges</button>
            </div>
            <form id="judge-form" class="flex-1 bg-white shadow-lg rounded-lg p-6 mt-6">
                <input type="hidden" id="existing-judge" name="existing-judge">
                <div id="image-container" class="h-40 border gap-1 rounded flex items-center justify-center flex-col overflow-hidden">
                    <label for="image" class="block font-medium">Judge Image:</label>
                    <input type="file" id="image" name="image" accept="image/*" 
                        class="w-full p-2 border rounded cursor-pointer text-center">
                    <p class="mt-2 text-sm text-gray-500">The image is optional.</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-gray-700 font-bold">Name:</label>
                        <input type="text" id="name" name="name" class="w-full border-gray-300 rounded-lg p-2" placeholder="Enter judge's name" required>
                    </div>
                    <div>
                        <label for="event_id" class="block text-gray-700 font-bold">Event ID:</label>
                        <select id="event_id" name="event_id" class="w-full border-gray-300 rounded-lg p-2">
                            <!-- Dynamically populated options -->
                        </select>
                    </div>
                    <div>
                        <label for="qualification" class="block text-gray-700 font-bold">Qualification:</label>
                        <input type="text" id="qualification" name="qualification" class="w-full border-gray-300 rounded-lg p-2" placeholder="Enter qualification">
                    </div>
                    <div>
                        <label for="status" class="block text-gray-700 font-bold">Status:</label>
                        <select id="status" name="status" class="w-full border-gray-300 rounded-lg p-2">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-between items-center mt-6">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded"><i class="fa fa-save"></i> Save Judge</button>
                    <button type="reset" class="bg-gray-300 px-4 py-2 rounded"><i class="fa fa-eraser"></i> Clear Form</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(document).on('reset', 'form', function() {
            
            $('#image').val('');
            
            
            $('#image').trigger('change');
            
            console.log('Form has been reset and image input cleared.');
        });
        
        $(document).on('change', '#image', function(e) {
            const file = e.target.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(event) {
                    const imagePreview = `
                        <div class="h-40 flex items-center justify-center">
                            <img src="${event.target.result}" alt="Contestant Image" 
                                class="max-h-full object-contain rounded">
                        </div>
                        <input type="file" id="image" name="image" accept="image/*" 
                            class="w-1/2 p-2 border rounded cursor-pointer">
                    `;

                    const fileInput = e.target; 
                    console.log(fileInput);
                    const parent = $(e.target).parent();

                    
                    parent.removeClass('flex-col').addClass('flex-row');
                    parent.html(imagePreview);

                    
                    const newInput = parent.find('#image')[0]; 

                    
                    newInput.files = fileInput.files; 
                };

                reader.readAsDataURL(file);
            } else{
                const originalImageForm = `
                    <label for="image" class="block font-medium">Judge Image:</label>
                    <input type="file" id="image" name="image" accept="image/*" 
                        class="w-full p-2 border rounded cursor-pointer text-center">
                    <p class="mt-2 text-sm text-gray-500">The image is optional.</p>
                `;
                $(e.target).parent().html(originalImageForm).removeClass('flex-row').addClass('flex-col');

            }
        });

        const SwalCustom = Swal.mixin({
            didOpen: () => {
                document.documentElement.classList.remove('swal2-height-auto');
                document.body.classList.remove('swal2-height-auto');
            }
        });
        
        $('#toggle-sidebar').click(function () {
            $('#sidebar').toggleClass('hidden');
        });

        $('#close-sidebar').click(function () {
            $('#sidebar').addClass('hidden');
        });

        
        function loadJudges() {
            $.ajax({
                url: 'ajax/judges/fetch_judges.php', 
                type: 'GET',
                success: function (data) {
                    $('#judges-list').html(data);
                },
                error: function () {
                    $('#judges-list').html('<p class="text-red-500">Failed to load judges.</p>');
                }
            });
        }

        
        function loadEventIds() {
            $.ajax({
                url: 'ajax/judges/fetch_events.php', 
                type: 'GET',
                success: function (data) {
                    $('#event_id').html(data);
                },
                error: function () {
                    alert('Failed to load event IDs.');
                }
            });
        }

        
        $('#judge-form').submit(function (e) {
            e.preventDefault();
            var formData = new FormData(this); 
            var existingJudge = $('#existing-judge').val(); 

            var url = 'ajax/judges/add_judges.php'; 
            var successMessage = 'Judge saved successfully!';
            var errorMessage = 'Failed to save judge.';

            
            if (existingJudge) {
                url = 'ajax/judges/update_judges.php'; 
                successMessage = 'Judge updated successfully!';
                errorMessage = 'Failed to update judge.';
            }

            $.ajax({
                url: url, 
                type: 'POST',
                data: formData,
                contentType: false, 
                processData: false, 
                success: function (response) {
                    SwalCustom.fire('Success', successMessage, 'success');
                    $('#judge-form')[0].reset(); 

                    const originalImageForm = `
                        <label for="image" class="block font-medium">Judge Image:</label>
                        <input type="file" id="image" name="image" accept="image/*" class="w-full p-2 border rounded cursor-pointer text-center">
                        <p class="mt-2 text-sm text-gray-500">The image is optional.</p>
                    `;
                    $('#image-container').html(originalImageForm).removeClass('flex-row').addClass('flex-col');
                    loadJudges(); 
                },
                error: function () {
                    SwalCustom.fire('Error', errorMessage, 'error');
                }
            });
        });


        
        loadJudges();
        loadEventIds();

        
        $(document).on('click', '.delete-judge', function () {
            const judgeId = $(this).data('id');
            $.ajax({
                url: 'ajax/judges/delete_judges.php',
                type: 'POST',
                data: { id: judgeId }, 
                success: function (response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        SwalCustom.fire('Success', result.message, 'success');
                        loadJudges(); 
                    } else {
                        SwalCustom.fire('Error', result.message, 'error');
                    }
                },
                error: function () {
                    SwalCustom.fire('Error', 'Failed to delete judge.', 'error');
                }
            });
        });


        
        $(document).on('click', '.edit-judge', function () {
            const judgeId = $(this).data('id');
            $.ajax({
                url: 'ajax/judges/get_judges.php',
                type: 'GET',
                data: { id: judgeId },
                success: function (response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        const judge = result.data;
                        $('#name').val(judge.name);
                        $('#event_id').val(judge.event_id);
                        $('#qualification').val(judge.qualification);
                        $('#status').val(judge.status);
                        $('#existing-judge').val(judge.judge_id);
                        console.log($('#existing-judge').val());
                        
                        
                        
                        if (result.image) {
                            const newSrc = result.image ? 'uploads/' + result.image.split('/').pop() : '';
                            $('#image-container').html(`
                                <div class="h-40 flex items-center justify-center">
                                    <img src="${newSrc}" alt="Judge Image" class="max-h-full object-contain rounded">
                                </div>
                                <input type="file" id="image" name="image" accept="image/*" class="w-1/2 p-2 border rounded cursor-pointer value="${newSrc}"">
                            `).removeClass('flex-col').addClass('flex-row');
                        } else {
                            $('#image-container').html(`
                                <input type="file" id="image" name="image" accept="image/*" class="w-1/2 p-2 border rounded cursor-pointer">
                            `);
                        }

                        $('#sidebar').addClass('hidden');
                    } else {
                        SwalCustom.fire('Error', result.message, 'error');
                    }
                },
                error: function () {
                    SwalCustom.fire('Error', 'Failed to fetch judge details.', 'error');
                }
            });
        });

    </script>
</body>
</html>
