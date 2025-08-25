<?php
session_start();
require_once 'db_connection.php'; 

function isTableEmpty($conn, $tableName) {
    $query = "SELECT COUNT(*) as count FROM $tableName";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['count'] == 0;
}

$tables = ['events', 'contestants', 'awards', 'multimedia'];
$allEmpty = true;

foreach ($tables as $table) {
    if (!isTableEmpty($conn, $table)) {
        $allEmpty = false;
        break;
    }
}

if ($allEmpty) {
    header("Location: data_setup.php");
    exit();
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACLC PHMIS</title>
        <!--- External CSS --->
    <link rel="stylesheet" href="styles/main.css?v=<?php echo time();?>">
    <link rel="stylesheet" href="styles/gallery.css?v=<?php echo time();?>">
        <!--- Font Awesome --->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
        <!--- jQuery --->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <!--- Typed JS --->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.11/typed.min.js"></script>
        <!--- Way Points --->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
        <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
        <!-- Owl Carousel JS (load after jQuery) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="scripts/main.js?v=<?php echo time();?>"></script>
    <script src="scripts/gallery.js?v=<?php echo time();?>"></script>
</head>
<body>
    <div class="scroll-up-btn">
        <i class="fas fa-angle-up"></i>
    </div>
    <div class="gallery-btn">
        <i class="fas fa-th"></i>
    </div>
    <nav class="navbar">
        <div class="max-width">
            <img id="aclc-logo" src="assets/aclc-logo.png"/>
            <div class="logo"><a href="#"><span>Pageant History Management Information System</span></a></div>
    
            <div class="icons" style="flex-grow: 1; display: flex; justify-content: end;">
                <?php if (isset($_SESSION['username'])): ?>
                    <!-- If user is logged in, show username and logout button -->
                    <div style="display: flex; align-items: center; gap: 10px; width: max-content">
                        <span id="user-username" style="font-size: 26px; font-weight: bold; color: white;">
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>
                        <form action="logout.php" method="post" style="margin: 0; display: inline;">
                            <button type="submit" style="border: none; background: none; cursor: pointer;">
                                <i class="fas fa-sign-out-alt" style="font-size: 38px; color: #F44336;" title="Logout"></i>
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <!-- If user is not logged in, show login button -->
                    <div class="fas fa-user" id="login-btn"></div>
                <?php endif; ?>
            </div>
        </div>   
        <?php if (!isset($_SESSION['username'])): ?> 
            <form method="POST" action="quick_login.php" class="login-form">
                <h3>Quick Login</h3>
                <br>
                <input type="username" name="username" placeholder="Enter Username" class="box">
                <input type="password" name="password" placeholder="Enter Password" class="box">
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="error-message">
                        <span class="quick_login_error"><?php echo $_SESSION['error']; ?></span>
                        <?php unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>
                <input type="submit" name="login_user" value="Login" class="btn"> 
                <a href="register.php" class="new_account">New Account?</a>  
            </form>
            <script>
                let loginForm = document.querySelector('.login-form');
                document.querySelector('#login-btn').onclick = () =>{
                    loginForm.classList.toggle('active');
                    navbar.classList.remove('active');
                }
            </script>
        <?php else: ?>
            <div class="user-details">
                <h3>Welcome, <?php echo $_SESSION['full_name']; ?>!</h3>
                <div class="user-info">
                    <p><i class="fas fa-user"></i> <span>Username: <?php echo $_SESSION['username']; ?></span></p>
                    <p><i class="fas fa-envelope"></i> <span>Email: <?php echo $_SESSION['email']; ?></span></p>
                    <p><i class="fas fa-user-shield"></i> <span>User Type: <?php echo $_SESSION['usertype']; ?></span></p>
                </div>
                <?php if ($_SESSION['usertype'] === 'admin'): ?> 
                    <a href="view_user_records.php" class="view-records">View User Records</a>
                <?php endif; ?>
            </div>
            <script>
                let userDetails = document.querySelector('.user-details');
                document.querySelector('#user-username').onclick = () =>{
                    userDetails.classList.toggle('active');
                    navbar.classList.remove('active');
                }
            </script>
        <?php endif; ?>

    </nav>
    <!-- home section start -->
    <section class="home" id="home">
        <img id="pageant-logo" src="assets/pageant-logo.png"/>
        <div class="max-width">
            <div class="home-content">
                <div class="text-1">ACLC College of Tacloban</div>
                <div class="text-2">Mr. & Ms. ACLC/<br>House Cup</div>
                <div class="text-3">We Have <span class="typing"></span></div>
            </div>
        </div>
    </section>
    <?php
        
        $contestants_query = "SELECT name, year FROM Contestants JOIN Events ON Contestants.event_id = Events.event_id";
        $contestants_result = mysqli_query($conn, $contestants_query);

        
        $contestant_strings = [];
        while ($contestant = mysqli_fetch_assoc($contestants_result)) {
            $contestant_strings[] = $contestant['name'] . " (" . $contestant['year'] . ")";
        }
    ?>
    <script>
        
        var contestants = <?php echo json_encode($contestant_strings); ?>;
        console.log(contestants);

        var typed = new Typed(".typing", {
            strings: contestants,  
            typeSpeed: 100,
            backSpeed: 180,
            loop: true
        });
    </script>
    
    <!-- Recent Pageant Events Section -->
    <section class="recent-events">
        <?php 
            $isAdmin = isset($_SESSION['username']) && $_SESSION['usertype'] === 'admin';
            if ($isAdmin) {
        ?>
            <button id="edit-recent-events-btn" class="edit-btn">
                <i class="fas fa-edit"></i> Edit Recent Events
            </button>
        <?php } ?>

        <div class="container">
            <h2 class="recent-events-heading">Recent Pageant Events</h2>
            <!-- Owl Carousel -->
            <div class="owl-carousel owl-theme">
                <?php
                    $query = "SELECT media_id, file_path, title, description 
                            FROM EventMedia 
                            WHERE type = 'recent' 
                            LIMIT 4";
                    $result = $conn->query($query);

                    if ($result && $result->num_rows > 0) {
                        while ($media = $result->fetch_assoc()) {
                            $image_path = $media ? 'uploads/' . basename($media['file_path']) : null;
                            $title = htmlspecialchars($media['title'] ?? 'Event Image');
                            $description = htmlspecialchars($media['description'] ?? '');
                ?>
                            <div class="item" id="media-<?php echo $media['media_id'];?>">
                                <img src="<?php echo $image_path; ?>" alt="<?php echo $title; ?>" class="event-image">
                                <?php if (!empty($description)) { ?>
                                    <!-- <p class="event-description"><?php echo $description; ?></p> -->
                                <?php } ?>
                            </div>
                <?php
                        }
                    } else {
                ?>
                        <div class="item">
                            <p class="no-data-message">No recent events available at the moment.</p>
                        </div>
                <?php
                    }
                ?>
            </div>
        </div>

        <!-- Modal -->
        <div id="recent-modal" class="recent-modal">
            <div class="recent-modal-content">
                <div class="recent-modal-heading">
                    <?php
                        
                        $query = "SELECT media_id, file_path FROM EventMedia WHERE type = 'recent' LIMIT 4";
                        $result = $conn->query($query);

                        
                        $isFirstButton = true;
                        $imageCount = 1;

                        
                        if ($result && $result->num_rows > 0) {
                            
                            while ($media = $result->fetch_assoc()) {
                                $mediaId = $media['media_id']; 
                                $image_path = $media ? 'uploads/' . basename($media['file_path']) : null;
                                
                                
                                $activeClass = ($isFirstButton) ? 'active' : '';
                                echo '<button class="image-btn '.$activeClass.'" data-media-id="'.$mediaId.'">';
                                echo '<img src="'.$image_path.'" alt="Image '.$imageCount.'" class="image-btn-img"></button>';
                                $isFirstButton = false; 
                                $imageCount++;
                            }
                        }

                        
                        for ($i = $imageCount; $i <= 4; $i++) {
                            $activeClass = ($i == 1) ? 'active' : ''; 
                            echo '<button class="image-btn '.$activeClass.'" data-media-id="0">Image '.$i.'</button>';
                        }
                    ?>
                </div>
                <span id="recent-close-modal" class="close">&times;</span>
                <h3>Edit Recent Events</h3>
                <form id="edit-recent-events-form">
                    <div class="input-container">
                        <label for="event-title"><i class="fas fa-pencil-alt"></i> Image Title:</label>
                        <input type="text" id="event-title" name="event-title" required>

                        <label for="event-description"><i class="fas fa-align-left"></i>Description:</label>
                        <textarea id="event-description" name="event-description" required></textarea>
                    </div>
                    <div class="image-input">
                        <div id="image-container">
                            <label for="image" class="block font-medium"><i class="fas fa-image"></i>Recent Media Image:</label>
                            <input type="file" id="event-image" name="event-image" accept="image/*">
                            <p>Please upload a clear image.</p>
                        </div>
                        <button type="submit" class="submit-btn">Save</button>
                    </div>
                </form>
            </div>
        </div>

    </section>


    <script>
        $(document).ready(function() {
            $(".recent-events .owl-carousel").owlCarousel({
                margin: 12,
                items: 1,                      
                loop: true,                    
                autoplay: false,                
                autoplayTimeout: 300,         
                autoplayHoverPause: true,      
                dots: true,                    
            });
        });
    </script>

    <!-- Events/Contestant Section -->
    <section class="teams" id="teams">
        <?php if (isset($_SESSION['username']) && $_SESSION['usertype'] === 'admin') : ?>
            <a href="edit_setup.php" class="edit-btn">
                <i class="fas fa-edit"></i> Edit Contestants/Events
            </a>
        <?php endif; ?>
        <div class="max-width">
            <h2 class="title">ACLC Pageant History</h2>

            <!-- Search Box -->
            <div class="search-container">
                <div class="input-wrapper">
                    <i class="fas fa-search search-icon"></i> <!-- Font Awesome Icon -->
                    <input type="text" id="search-input" class="search-input" placeholder="Search for contestants...">
                </div>
            </div>

            <div id="event-results">
            <?php
            
            $events_per_page = 4;

            
            $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

            
            $offset = ($current_page - 1) * $events_per_page;

            
            $events_query = "SELECT * FROM Events LIMIT $events_per_page OFFSET $offset";
            $events_result = mysqli_query($conn, $events_query);

            
            while ($event = mysqli_fetch_assoc($events_result)) {
                echo '<h3 class="event-title"> <i class="fas fa-calendar-check"></i>' . '  ' . htmlspecialchars($event['theme']) . ' (' . $event['year'] . ')</h3>';
                echo '<div class="carousel owl-carousel">';

                
                $contestants_query = "SELECT * FROM Contestants WHERE event_id = " . $event['event_id'];
                $contestants_result = mysqli_query($conn, $contestants_query);

                
                if (mysqli_num_rows($contestants_result) == 0) {
                    echo '<p class="no-contestants-message">No contestants available for this event.</p>';
                } else {
                    
                    while ($contestant = mysqli_fetch_assoc($contestants_result)) {
                        
                        $media_query = "SELECT file_path FROM Multimedia WHERE contestant_id = " . $contestant['contestant_id'] . " LIMIT 1";
                        $media_result = mysqli_query($conn, $media_query);
                        $media = mysqli_fetch_assoc($media_result);

                        
                        $image_path = $media ? 'uploads/' . basename($media['file_path']) : null;

                        
                        $firstLetter = strtoupper($contestant['name'][0]); 

                        
                        echo '<div class="card cursor-pointer" data-contestant-id="' . htmlspecialchars($contestant['contestant_id']) . '">';
                        echo '<div class="box">';
                        
                        
                        if ($image_path) {
                            echo '<img src="' . htmlspecialchars($image_path) . '" alt="Contestant Image">';
                        } else {
                            echo '<div class="placeholder">' . htmlspecialchars($firstLetter) . '</div>';
                        }
                        
                        
                        echo '<div class="text">' . htmlspecialchars($contestant['name']) . '</div>';
                        echo '<p>(' . htmlspecialchars($contestant['level']) . ' - ' . htmlspecialchars($contestant['house']) . ')</p>';

                        
                        $award_query = "SELECT name FROM Awards WHERE recipient = " . $contestant['contestant_id'];
                        $award_result = mysqli_query($conn, $award_query);
                        if ($award = mysqli_fetch_assoc($award_result)) {
                            echo '<p><strong>Award:</strong> ' . htmlspecialchars($award['name']) . '</p>';
                        }
                        
                        echo '</div>'; 
                        echo '</div>'; 
                    }
                }
                echo '</div>'; 
            }

            
            $total_events_query = "SELECT COUNT(*) AS total_events FROM Events";
            $total_events_result = mysqli_query($conn, $total_events_query);
            $total_events = mysqli_fetch_assoc($total_events_result)['total_events'];

            
            $total_pages = ceil($total_events / $events_per_page);
            ?>

            </div>

            <!-- Pagination -->
            <div id="pagination" class="pagination-container">
                <!-- First Page -->
                <button data-page="1" class="pagination-btn <?php if ($current_page == 1) echo 'disabled'; ?>">First</button>

                <!-- Previous Page -->
                <button data-page="<?php echo max(1, $current_page - 1); ?>" class="pagination-btn <?php if ($current_page == 1) echo 'disabled'; ?>">Prev</button>

                <!-- Page Numbers -->
                <span id="page-numbers">Page <?php echo $current_page . ' of ' . $total_pages; ?></span>

                <!-- Next Page -->
                <button data-page="<?php echo min($total_pages, $current_page + 1); ?>" class="pagination-btn <?php if ($current_page == $total_pages) echo 'disabled'; ?>">Next</button>

                <!-- Last Page -->
                <button data-page="<?php echo $total_pages; ?>" class="pagination-btn <?php if ($current_page == $total_pages) echo 'disabled'; ?>">Last</button>
            </div>

        </div>
    </section>
    <script>
        $(document).ready(function() {
            
            $('.pagination-btn').on('click', function() {
                var page = $(this).data('page');  
                
                
                if ($(this).hasClass('disabled')) return;

                
                $.ajax({
                    url: 'ajax/fetch_events.php',  
                    type: 'GET',
                    data: { page: page },
                    success: function(response) {
                        
                        $('#event-results').html(response);

                        
                        $('.carousel').owlCarousel({
                            margin: 20,
                            loop: true,
                            autoplay: true,
                            autoplayTimeout: 1500,
                            autoplayHoverPause: true,
                            responsive: {
                                0: {
                                    items: 1,
                                    nav: false
                                },
                                600: {
                                    items: 2,
                                    nav: false
                                },
                                1000: {
                                    items: 3,
                                    nav: false
                                }
                            }
                        });

                        
                        updatePaginationControls(page);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching events:", error);
                    }
                });
            });

            
            function updatePaginationControls(currentPage) {
                var totalPages = <?php echo $total_pages; ?>;

                
                if (currentPage == 1) {
                    $('#pagination button[data-page="1"]').addClass('disabled');
                    $('#pagination button[data-page="' + (currentPage - 1) + '"]').addClass('disabled');
                } else {
                    $('#pagination button[data-page="1"]').removeClass('disabled');
                    $('#pagination button[data-page="' + (currentPage - 1) + '"]').removeClass('disabled');
                }

                if (currentPage == totalPages) {
                    $('#pagination button[data-page="' + totalPages + '"]').addClass('disabled');
                    $('#pagination button[data-page="' + (currentPage + 1) + '"]').addClass('disabled');
                } else {
                    $('#pagination button[data-page="' + totalPages + '"]').removeClass('disabled');
                    $('#pagination button[data-page="' + (currentPage + 1) + '"]').removeClass('disabled');
                }
            }
        });

    </script>

    <!-- Modal -->
    <div class="modal-overlay" id="modal-overlay"></div>
    <div class="modal" id="contestant-modal">
        <div class="modal-content">
            <div class="modal-left">
                <img src="default-placeholder.jpg" id="modal-image" alt="Contestant Image">
            </div>
            <div class="modal-right">
                <h2>
                    <i class="fas fa-user"></i> 
                    <span id="modal-name">Contestant Name</span>
                </h2>
                <div class="details">
                    <p>
                        <i class="fas fa-house-user"></i> 
                        <strong>House:</strong> <span id="modal-house">House Name</span>
                    </p>
                    <p>
                        <i class="fas fa-tag"></i> 
                        <strong>Category:</strong> <span id="modal-category">Category</span>
                    </p>
                    <p>
                        <i class="fas fa-calendar-alt"></i> 
                        <strong>Year First Joined:</strong> <span id="modal-year">Year</span>
                    </p>
                    <p>
                        <i class="fas fa-trophy"></i> 
                        <strong>Appearances:</strong> <span id="modal-appearances">0</span>
                    </p>
                    <ul id="modal-awards">
                        <li><i>No awards available.</i></li>
                    </ul>
                </div>
            </div>
            <button class="modal-close" id="modal-close"><i class="fas fa-times"></i></button>
        </div>
    </div>

    <?php
    
    $isAdmin = isset($_SESSION['username']) && $_SESSION['usertype'] === 'admin';

    
    $query = "SELECT Judges.*, Multimedia.file_path 
            FROM Judges 
            LEFT JOIN Multimedia ON Judges.judge_id = Multimedia.judge_id";
    $result = $conn->query($query);
    $judges = $result->fetch_all(MYSQLI_ASSOC);

    
    shuffle($judges);
    $judgesToDisplay = array_slice($judges, 0, 3);
    ?>

    <section class="judge-section" id="judge-section">
        <span class="judges-heading">Prominent Judges</span>
        <?php if ($isAdmin): ?>
            <a href="edit_judges.php" class="edit-btn"><i class="fas fa-edit"></i> Edit/Add Judges</a>
        <?php endif; ?>
        <?php if (count($judges) > 0): ?>
            <div class="judges-grid">
                <?php foreach ($judgesToDisplay as $judge): ?>
                    <div class="judge-card">
                        <div class="judge-image">
                            <img src="<?php echo $judge['file_path'] ? 'uploads/' . basename($judge['file_path']) : 'default.png'; ?>" 
                                alt="<?php echo htmlspecialchars($judge['name']); ?>" class="judge-img">
                        </div>
                        <div class="judge-info">
                            <h3 class="judge-name"><?php echo htmlspecialchars($judge['name']); ?></h3>
                            <p class="judge-qualification">
                                <i class="fas fa-user-graduate"></i> <?php echo htmlspecialchars($judge['qualification']); ?>
                            </p>
                            <p class="judge-status">
                                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($judge['status']); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-judges-message">
                <p>No Judges records available.</p>
            </div>
        <?php endif; ?>
    </section>



    <!-- contact section start -->
    <section class="contact" id="contact">
        <div class="max-width">
            <h2 class="title">Contact us</h2>
            <div class="contact-content">
                <div class="column left">
                    <div class="text">Get in Touch</div>
                    <!-- Need to delete or change -->
                    <div class="icons">
                        <div class="row">
                            <i class="fas fa-user"></i>
                            <div class="info">
                                <div class="head">Name:</div>
                                <div class="sub-title">ACLC of Tacloban City</div>
                            </div>
                        </div>
                        <div class="row">
                            <i class="fas fa-map-marker-alt"></i>
                            <div class="info">
                                <div class="head">Address:</div>
                                <div class="sub-title">Real St. Tacloban City, Leyte</div>
                            </div>
                        </div>
                        <div class="row">
                            <i class="fas fa-envelope"></i>
                            <div class="info">
                                <div class="head">Email:</div>
                                <div class="sub-title">aclccollege@educ.php.com</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="column right">
                    <div class="text">Message us for inquiries</div>
                    <form action="#">
                        <div class="fields">
                            <div class="field name">
                                <input type="text" placeholder="Name" required>
                            </div>
                            <div class="field email">
                                <input type="email" placeholder="Email" required>
                            </div>
                        </div>
                        <div class="field">
                            <input type="text" placeholder="Subject" required>
                        </div>
                        <div class="field textarea">
                            <textarea cols="30" rows="10" placeholder="Message.." required></textarea>
                        </div>
                        <div class="button-area">
                            <button type="submit">Send message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <?php

    
    $query = "
        SELECT e.event_id, e.year, e.theme, em.media_id, em.title, em.description, em.file_path, em.media_format 
        FROM Events e 
        LEFT JOIN EventMedia em ON e.event_id = em.event_id AND em.type = 'gallery'
        WHERE e.year = (SELECT MAX(year) FROM Events)
        ORDER BY e.year DESC, em.uploaded_at ASC
        LIMIT 9";

    $result = mysqli_query($conn, $query);

    
    $galleryItems = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $galleryItems[] = $row;
        }
    }
    $isAdmin = isset($_SESSION['username']) && $_SESSION['usertype'] === 'admin';

    echo "<div class='gallery-overlay'>";
    echo "<span class='gallery-close'>&times;</span>";
    echo "<div class='arrow left'><i class='fas fa-chevron-left'></i></div>";
    $eventId = $galleryItems[0]['event_id'];
    echo "<div class='gallery' data-event-id=" . $eventId . "'>";
    $eventTitle = $galleryItems[0]['theme'] ?? 'Unknown Event'; 
    echo "<div class='gallery-item gallery-title' style='" . ($isAdmin ? "" : "pointer-events: none;") . "'>$eventTitle</div>";
    
    if (empty($galleryItems) || empty(array_filter($galleryItems, fn($item) => $item['file_path']))) {
        echo "<div class='no-media-message'>No media available for the this event.</div>";
        
        if ($isAdmin) {
            echo "<button type='button' id='upload-event-media'><i class='fas fa-upload' style='margin-right: 8px;'></i>Add Images</button>";
        }
    } else {
        foreach ($galleryItems as $index => $item) {
            $index += 1; 
            $image_path = $item['file_path'] ? 'uploads/' . basename($item['file_path']) : null;
            if ($image_path) {
                $mediaTag = $item['media_format'] === 'photo'
                    ? "<img src='{$image_path}' alt='{$item['title']}'>"
                    : "<video controls src='{$image_path}'></video>";
    
                $media_id = $item['media_id'];
                $title = htmlspecialchars($item['title'], ENT_QUOTES);
                $description = htmlspecialchars($item['description'], ENT_QUOTES);
    
                echo "
                    <div class='gallery-item item-$index' data-media-id='$media_id' data-title='$title' data-description='$description'>
                        $mediaTag
                        <div class='details'>$title: <br> $description</div>";
                        if ($isAdmin) {
                            echo "
                                <button class='replace-btn'><i class='fas fa-sync'></i></button>
                                <button class='delete-btn'><i class='fas fa-trash-alt'></i></button>
                            ";
                        }
                echo "   </div>";
                    
            } else {
                echo "
                    <div class='gallery-item item-$index empty'>
                        <div class='details'>No media for this slot.</div>
                    </div>";
            }
        }
        
        if ($isAdmin) {
            echo "<div class='prompt-message'>Clicked the event-title to batch edit the images.</div>";
        }
        
        
        $totalItems = count($galleryItems);
        $emptySlots = 9 - $totalItems;
    
        for ($i = 1; $i <= $emptySlots; $i++) {
            $index = $totalItems + $i;
            echo "
                <div class='gallery-item item-$index empty'>
                    <div class='details'>No media for this slot.</div>
                </div>";
        }
    }    
    echo "</div>";
    echo "<div class='arrow right'><i class='fas fa-chevron-right'></i></div>";
    echo "</div>";
    
    mysqli_close($conn);
    ?>

    <!-- Galerry Modal  -->
    <div class="gallery-modal">
        <span class="gallery-modal-close">&times;</span>
        <div class="gallery-modal-content">
            <?php 
                $isAdmin = isset($_SESSION['username']) && $_SESSION['usertype'] === 'admin';
                if ($isAdmin) {
            ?>
                <button class='replace-btn'><i class='fas fa-sync'></i></button>
                <button class='delete-btn'><i class='fas fa-trash-alt'></i></button>
            <?php } ?>
            <img src="" alt="">
            <div class="details"></div>
        </div>
    </div>

    <!-- footer section start -->
    <footer>
        <span>Created as a Capstone Project | <span class="far fa-copyright"></span> 2024 All rights reserved.</span>
    </footer>
</body>
</html>



