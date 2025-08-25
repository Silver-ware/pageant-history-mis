let shuffleInterval;

function shuffleGallery() {
    console.log("Set");
    const $gallery = $('.gallery');
    const $items = $gallery.children('.gallery-item').not('.gallery-title').not('.form').not('.empty');

    $items.sort(() => Math.random() - 0.5).appendTo($gallery);

    $items.each(function(index) {
        $(this).removeClass(function(index, className) {
            return (className.match(/\bitem-\d+\b/g) || []).join(' ');
        }).addClass(`item-${index + 1}`);
    });
}

function resetShuffleInterval() {
  if (shuffleInterval) {
      console.log("Reset");
      clearInterval(shuffleInterval);
      shuffleInterval = setInterval(shuffleGallery, 5000);
  }
}


$(document).ready(function(){
  $('.gallery-btn').on('click', function(){
    $('.gallery-overlay').css('display', 'flex').hide().fadeIn();
  });
  $('.gallery-close').on('click', function () {
    $('.gallery-overlay').fadeOut();
  });
  

  
  shuffleInterval = setInterval(shuffleGallery, 5000);

  let hoverDebounce;
  $('.gallery-item:not(.gallery-title):not(.empty)').hover(
      function () {
          clearTimeout(hoverDebounce);
          clearInterval(shuffleInterval);
      },
      function () {
          hoverDebounce = setTimeout(() => {
              if ($('.checkbox-style:checked').length === 0) {
                  resetShuffleInterval();
              }
          }, 300); 
      }
  );

  
  $(document).on('dblclick', '.gallery-item:not(.gallery-title):not(.form)', function (e) {
    const $this = $(this);
    console.log(e.target);
      if ($(e.target).is('.replace-btn, .delete-btn, .replace-btn *, .delete-btn *') || $this.hasClass('empty')) {
          return;
      }

      const title = $this.data('title');
      const description = $this.data('description');
      const src = $this.find('img').attr('src');
      const mediaId = $this.data('media-id');

      $('.gallery-modal img').attr('src', src);
      $('.gallery-modal-content').attr('data-media-id', mediaId);
      $('.gallery-modal .details').html(`<span class='gallery-modal-title'>
          ${title}</span><br> <span class='gallery-modal-des'>${description}</span>`);
      $('.gallery-modal').css('display', 'flex').hide().fadeIn();
  });
  
  $('.gallery-modal').click(function (e) {
      if (!$(e.target).closest('.gallery-modal-content').length) {
          $('.gallery-modal').fadeOut();
      }
  });

  
  $('.gallery-modal-close').on('click', function () {
    $('.gallery-modal').fadeOut();
  });

  
  $(document).on('click', '.gallery-title', function () {
    
    const anyCheckboxExists = $('.gallery-item').find('input[type="checkbox"]').length > 0;

    if (anyCheckboxExists) {
        
        $('.gallery-item').find('.checkbox-container').remove();
    } else {
        
        let checkboxNumber = 1;
        $(".gallery-item:not(.gallery-title):not(.form):not(.empty)").each(function() {
            $(this).append(`<div class="checkbox-container">
              <input type="checkbox" class="checkbox-style" id="checkbox${checkboxNumber}" name="selected-media">
              <label for="checkbox${checkboxNumber}" class="checkbox-label"></label>
            </div>`);
            checkboxNumber++;
        });
        if ($('#delete-batch-images').length > 0) {
          $('#delete-batch-images').replaceWith(`
              <button type="submit" id="upload-all-images"><i class='fas fa-upload' style='margin-right: 8px;'></i>Upload All Images</button>
          `);
      }
    }
    $('.gallery-item').find('.upload-btn').css('display', '');

    
    const totalItems = $('.gallery-item').not('.gallery-title').not('.empty').length;
    if (totalItems < 9) {
        let smallestEmptyItem = $('.gallery-item.empty').first();
        let smallestItemNumber = smallestEmptyItem.attr('class').match(/item-(\d+)/)[1];
    
        
        smallestEmptyItem.replaceWith(`
            <div class="gallery-item item-${smallestItemNumber} form">
                <button class="upload-btn" data-item-id="${smallestItemNumber}">
                    <i class="fas fa-photo-video" style="margin-right: 8px;"></i>Upload Media
                </button>
                <form class="gallery-upload-form" id="upload-form-${smallestItemNumber}" style="display:none;">
                    <label for="media-${smallestItemNumber}" class="upload-label">Upload Media</label>
                    <input type="file" id="media-${smallestItemNumber}" name="media-${smallestItemNumber}" accept="image/*,video/*" class="input-field">
    
                    <label for="title-${smallestItemNumber}" class="input-label">Title</label>
                    <input type="text" id="title-${smallestItemNumber}" name="title-${smallestItemNumber}" placeholder="Enter image title" class="input-field">
    
                    <label for="description-${smallestItemNumber}" class="input-label">Description</label>
                    <textarea id="description-${smallestItemNumber}" name="description-${smallestItemNumber}" placeholder="Enter image description" class="input-field"></textarea>
                </form>
            </div>
        `);

        $('.prompt-message').replaceWith(`
          <button type='submit' id='upload-all-images'><i class='fas fa-upload' style='margin-right: 8px;'></i>Upload Images</button>
          `);

        
        $(`.upload-btn[data-item-id="${smallestItemNumber}"]`).on('click', function() {
            
            $(this).remove();
            $(`#upload-form-${smallestItemNumber}`).toggle();
        });
    }
  });

  
  $(document).on('change', '.checkbox-style', function () {
    
    const anyCheckboxChecked = $('.checkbox-style:checked').length > 0;

    if (anyCheckboxChecked) {
        clearInterval(shuffleInterval);
        
        $('.gallery-item').find('.upload-btn').css('display', 'none');

        
        if ($('.prompt-message').length > 0) {
            
            $('.prompt-message').replaceWith(`
                <button type="button" id="delete-batch-images">Delete Selected Images</button>
            `);
        } else {
            
            $('#upload-all-images').replaceWith(`
                <button type="button" id="delete-batch-images"><i class="fas fa-trash-alt" style='margin-right: 8px;'></i>Delete Selected Images</button>
            `);
        }
    } else {
        shuffleInterval = resetShuffleInterval();
        console.log(shuffleInterval);
        
        $('.gallery-item').find('.upload-btn').css('display', '');

        
        if ($('#delete-batch-images').length > 0) {
            $('#delete-batch-images').replaceWith(`
                <button type="submit" id="upload-all-images"><i class='fas fa-upload' style='margin-right: 8px;'></i>Upload All Images</button>
            `);
        }
    }
  });

  $(document).on('click', '.delete-btn', function () {
    
    const mediaId = $(this).parent().data('media-id');

    
    if (!confirm('Are you sure you want to delete this media?')) {
        return;
    }

    
    $.ajax({
        url: 'ajax/gallery/delete_event_media.php', 
        type: 'POST',
        data: { media_id: mediaId },
        success: function (response) {
            try {
                const result = JSON.parse(response);

                if (result.success) {
                    const $mediaElement = $(`[data-media-id="${mediaId}"]`);
                    var itemIndex = $mediaElement.attr('class').split(' ').find(cls => cls.startsWith('item-'));
                    const emptyGalleryItem = `
                      <div class='gallery-item ${itemIndex} empty'>
                        <div class='details'>No media for this slot.</div>
                      </div>"`;
                    $mediaElement.replaceWith(emptyGalleryItem);

                    setTimeout(function() {
                      
                      if ($('div.gallery-item').not('.form, .empty, .gallery-title').length === 0) {
                          
                          const galleryTitle = $('.gallery-title');
                          $('.gallery').html('');
                          $('.gallery').append(galleryTitle);
                          $('.gallery').append(`
                              <div class='no-media-message'>No media available for this event.</div>
                              <button type='button' id='upload-event-media'>
                                  <i class='fas fa-upload' style='margin-right: 8px;'></i>Add Images
                              </button>
                          `);
                      }
                    }, 0);

                    
                    $('.gallery-modal-close').click();
                  
                } else {
                    alert('Failed to delete media. Please try again.');
                }
            } catch (e) {
                console.error('Invalid JSON response:', response);
                alert('An error occurred. Please try again.');
            }
        },
        error: function (xhr, status, error) {
            console.error('AJAX Error:', error);
            alert('An error occurred. Please try again.');
        }
    });
  });

  $(document).on('click', '#delete-batch-images', function() {
    
    const $selectedGalleries = $('div.gallery-item')
        .not('.form, .empty')
        .has('input.checkbox-style:checked');

    if ($selectedGalleries.length === 0) {
        alert('No images selected for deletion.');
        return;
    }

    console.log($selectedGalleries);

    
    const mediaIds = $selectedGalleries.map(function() {
        return $(this).data('media-id');
    }).get();

    console.log(mediaIds);

    
    $.ajax({
        url: 'ajax/gallery/delete_batch_media.php',  
        type: 'POST',
        data: { mediaIds: mediaIds },
        success: function(response) {
            const result = JSON.parse(response);
            if (result.success) {
                
                $selectedGalleries.each(function() {
                    const itemIndex = $(this).attr('class').split(' ').find(cls => cls.startsWith('item-')); 
                    const emptyGalleryItem = `
                      <div class='gallery-item ${itemIndex} empty'>
                        <div class='details'>No media for this slot.</div>
                      </div>`;
                    $(this).replaceWith(emptyGalleryItem); 
                });
                setTimeout(function() {
                  
                  
                  
                  if ($('div.gallery-item').not('.form, .empty, .gallery-title').length === 0) {
                    
                    const galleryTitle = $('.gallery-title');
                    $('.gallery').html('');
                    $('.gallery').append(galleryTitle);
                    $('.gallery').append(`
                        <div class='no-media-message'>No media available for this event.</div>
                        <button type='button' id='upload-event-media'>
                            <i class='fas fa-upload' style='margin-right: 8px;'></i>Add Images
                        </button>
                    `);
                  }
                }, 0);  
            } else {
                alert('Error deleting selected items.');
            }
        },
        error: function(xhr, status, error) {
            console.error('Deletion failed:', error);
        }
    });
  });


  $(document).on('click', '.replace-btn', function () {
    const $button = $(this); 
    const mediaId = $button.parent().data('media-id'); 
    const $media = $button.siblings('img, video'); 

    
    const $fileInput = $('<input>', {
        type: 'file',
        accept: 'image/*,video/*', 
        style: 'display: none;',
        change: function () {
            const file = this.files[0];
            if (file) {
                
                const formData = new FormData();
                formData.append('media_id', mediaId);
                formData.append('media_file', file);

                
                $.ajax({
                    url: 'ajax/gallery/update_event_media.php', 
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        try {
                            const result = JSON.parse(response);
                            if (result.success) {
                                
                                const newSrc = result.file_path ? 'uploads/' + result.file_path.split('/').pop() : '';
                                $media.attr('src', newSrc);
                                $('.gallery-modal img').attr('src', newSrc);
                                alert('Media updated successfully.');
                            } else {
                                alert('Failed to update media: ' + result.message);
                            }
                        } catch (error) {
                            console.error('Error parsing JSON response:', error);
                            alert('An unexpected error occurred.');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', error);
                        alert('Failed to update media.');
                    }
                });
            }
        }
    });

    
    $fileInput[0].click();
  });


  $(document).on('click', '.gallery-item:not(.gallery-title)', function (e) {
    e.stopPropagation();

    $(this).find('.checkbox-style').prop('checked', function(i, val) {
        return !val;
    }).trigger('change');
  });

  $(document).on('click', '.arrow', function () {
    
    let lastEvent = false;
    const direction = $(this).hasClass('right') ? 'next' : 'previous';
    let currentEventId = $('.gallery').data('event-id'); 

    
    if (currentEventId === undefined){
      currentEventId = $('.gallery-overlay .no-gallery-message').data('last-event-id'); 
      lastEvent = true;
      console.log("Y", $('.gallery-overlay .no-gallery-message').data('last-event-id'));
    }
    
    
    if (!currentEventId) {
      alert('No event ID available to navigate.');
      return;
    }

    
    $.ajax({
        url: 'ajax/gallery/fetch_gallery.php', 
        method: 'POST',
        data: { direction: direction, current_event_id: currentEventId,  last_event: lastEvent}, 
        success: function (response) {
            $newGallery = $(response);
            
            if($newGallery.find('.no-gallery-message').length === 1){
              if(direction == 'next'){
                console.log($newGallery);
                $('.arrow.right').css({
                  'opacity': '0.3',
                  'pointer-events': 'none',
                });
              } else{
                $('.arrow.left').css({
                  'opacity': '0.3',
                  'pointer-events': 'none',
                });
              }
            } else{
              $('.arrow').css({
                'opacity': '1',
                'pointer-events': 'auto',
              });
            }
            $('.gallery').replaceWith(response);
            console.log(response);
        },
        error: function () {
            alert('Failed to load gallery.');
        },
    });
  });

  $(document).on('click', '#upload-event-media', function () {
    let galleryContainers = '';
  
    
    for (let i = 1; i <= 9; i++) {
      galleryContainers += `
        <div class="gallery-item item-${i} form">
          <div class="index">${i}</div>
          <form class="gallery-upload-form" id="upload-form-${i}">
            <label for="media-${i}" class="upload-label">Upload Media</label>
            <input type="file" id="media-${i}" name="media-${i}" accept="image/*,video/*" class="input-field">
            
            <label for="title-${i}" class="input-label">Title</label>
            <input type="text" id="title-${i}" name="title-${i}" placeholder="Enter image title" class="input-field">
  
            <label for="description-${i}" class="input-label">Description</label>
            <textarea id="description-${i}" name="description-${i}" placeholder="Enter image description" class="input-field"></textarea>
         </form>
        </div>
      `;
    }
  
    
    $('.gallery .no-media-message').replaceWith(galleryContainers);
    $(this).replaceWith(`
      <button type='submit' id='upload-all-images'><i class='fas fa-upload' style='margin-right: 8px;'></i>Upload Images</button>
      `);
    clearInterval(shuffleInterval);
  });

  
  $(document).on('mouseenter', '.gallery-item.form', function () {
      if (!$(this).find('form').is(':visible')) {
          return; 
      }
      const $this = $(this);
      const contentHeight = $this.prop('scrollHeight');
      const containerHeight = $this.outerHeight();
      const tolerance = 0.05;

      console.log("Diff:", contentHeight - containerHeight)

      if (contentHeight - containerHeight < tolerance) {
          $this.css({
              'height': 'max-content',
              'position': 'absolute', 
              'transform': 'translateY(-10px)', 
              'z-index': '9999' 
          });
      }
  });

  $(document).on('mouseleave', '.gallery-item:not(.gallery-title)', function () {
      if (!$(this).find('form').is(':visible')) {
          return; 
      }
      $(this).css({
          'height': '',
          'position': '', 
          'transform': '', 
          'z-index': '' 
      });
  });


  
  $(document).on('click', "#upload-all-images", function (e) {
    e.preventDefault(); 

    
    let formData = new FormData();

    
    let eventId = $(".gallery").data("event-id");
    if (!eventId) {
        alert("Event ID is missing. Cannot upload images.");
        return;
    }
    formData.append("event_id", eventId); 

    
    $(".gallery-upload-form").each(function () {
        let formId = $(this).attr("id");

        
        let fileInput = $(this).find('input[type="file"]')[0];
        if (fileInput.files.length > 0) {
            
            formData.append(`${formId}-file`, fileInput.files[0]);

            
            let title = $(this).find('input[type="text"]').val();
            formData.append(`${formId}-title`, title);

            
            let description = $(this).find('textarea').val();
            formData.append(`${formId}-description`, description);
        }
    });

    
    for (let pair of formData.entries()) {
        console.log(pair[0] + ': ' + pair[1]);
    }

    
    $.ajax({
        url: 'ajax/gallery/upload_gallery.php', 
        type: 'POST',
        data: formData,
        processData: false, 
        contentType: false, 
        success: function (response) {
            console.log("Upload successful:", response);
            const data = JSON.parse(response);

            if (data.success) {
                const currentEventId = data.event_id;

                
                $.ajax({
                    url: 'ajax/gallery/fetch_gallery.php',
                    type: 'POST',
                    data: {
                        current_event_id: currentEventId,
                        direction: 'next', 
                        last_event: true 
                    },
                    success: function (html) {
                        
                        $('.gallery').replaceWith(html);

                        
                        alert('Media uploaded and gallery updated successfully.');
                    },
                    error: function () {
                        alert('Failed to fetch updated gallery.');
                    }
                });
            } else {
                alert('Error: ' + (data.error || 'Failed to save media.'));
            }
        },
        error: function (xhr, status, error) {
            console.error("Error during upload:", error);
            alert("An error occurred during the upload.");
        }
    });
  });

});
