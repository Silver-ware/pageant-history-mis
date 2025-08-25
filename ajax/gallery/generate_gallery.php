<?php 
session_start();

$isAdmin = isset($_SESSION['username']) && $_SESSION['usertype'] === 'admin';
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
?>