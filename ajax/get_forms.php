<?php
if (isset($_GET['event_id'])) {
    $event_id = intval($_GET['event_id']);

    $tab_id = "tab-" . $event_id;
    echo '
        <div class="original-form hidden">
        <form id="excelForm" enctype="multipart/form-data" class="mb-2 w-full flex gap-1 hidden">
            <label for="excelFile">Upload Excel File of Official Candidates - Event ' . htmlspecialchars($event_id) . ':</label>
            <input type="file" id="excelFile" name="excelFile" accept=".xlsx, .xls" required>
            <button type="submit" class="flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg shadow-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400">
                <i class="fas fa-upload mr-2"></i> <!-- Font Awesome icon -->
                Upload
            </button>
        </form>
        <form id="contestantForm' . htmlspecialchars($event_id) . '" enctype="multipart/form-data">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left side: Image input -->
                <div id="image-container" class="h-40 border rounded flex items-center justify-center overflow-hidden">
                    <label for="image" class="block font-medium">Contestant Image</label>
                    <input type="file" id="image" name="image" accept="image/*" 
                        class="w-full p-2 border rounded cursor-pointer">
                    <p class="mt-2 text-sm text-gray-500">Upload a clear image of the contestant.</p>
                </div>
                
                <!-- Right side: Other input fields -->
                <div>
                    <div class="mb-4">
                        <label for="name" class="block font-medium">Name:</label>
                        <input type="text" id="name" name="name" class="w-full p-2 border rounded" 
                            placeholder="Enter the constestant name." required>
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
            </div>
        </form>
        </div>';
}
?>
