
$(document).ready(function(){
  $(window).scroll(function(){
      if(this.scrollY > 20){
          $('.navbar').addClass("sticky");
      }else{
          $('.navbar').removeClass("sticky");
      }
      
      if(this.scrollY > 500){
          $('.scroll-up-btn').addClass("show");
          $('.gallery-btn').addClass("show");
      }else{
          $('.scroll-up-btn').removeClass("show");
          $('.gallery-btn').removeClass("show");
      }
  });

    const $section = $('.recent-events'); 

    function isAtLeast80PercentVisible(element) {
        const rect = element[0].getBoundingClientRect();
        const viewportHeight = window.innerHeight;
    
        const sectionHeight = rect.height;
        const visibleHeight = Math.min(viewportHeight, rect.bottom) - Math.max(0, rect.top);
        return visibleHeight / sectionHeight >= 0.8;
    }
    
    function checkSection() {
        if (isAtLeast80PercentVisible($section)) {
            
            $section.css({
                'background': 'rgb(140 200 253 / 50%)', 
                'backdrop-filter': 'blur(10px)', 
            });
            $section.find('.container').css('border-top', '5px solid rgba(115, 124, 255, 0.42)');
            
        } else {
            
            $section.css({
                'background': 'linear-gradient(rgb(152, 198, 255), rgb(66 66 66))', 
                'backdrop-filter': 'none',
            });
            $section.find('.container').css('border-top', '');
        }
    }
    
    
    $(window).on('scroll resize', checkSection);
    
    
    checkSection();
  

  
  $('.scroll-up-btn').click(function(){
      $('html').animate({scrollTop: 0});
      
      $('html').css("scrollBehavior", "auto");
  });
  $('.navbar .menu li a').click(function(){
      
      $('html').css("scrollBehavior", "smooth");
  });
  
  $('.menu-btn').click(function(){
      $('.navbar .menu').toggleClass("active");
      $('.menu-btn i').toggleClass("active");
  });
  
  
  $('.carousel').owlCarousel({
      margin: 20,
      loop: true,
      autoplay: true,
      autoplayTimeOut: 500,
      autoplayHoverPause: true,
      responsive: {
          0:{
              items: 1,
              nav: false
          },
          600:{
              items: 2,
              nav: false
          },
          1000:{
              items: 3,
              nav: false
          }
      }
  });


    
  $('#search-input').on('input', function () {
    const query = $(this).val().trim();
    
    if (query === '') {
        $('.contestants-container').remove();
        
        $('#event-results').show();  
        $('#pagination').css('display', 'flex');
        
        
        $('.carousel').show(); 
        
        
        $('#search-results').hide();
    } else {
        
        $.ajax({
            url: 'ajax/search_contestants.php',
            type: 'GET',
            data: { search: query },
            success: function (response) {
                $('#event-results').hide(); 
                $('#pagination').css('display', 'none'); 
                
                
                
                $('.contestants-container').remove();
                var parent = $('#event-results').parent();
                parent.append(response).show(); 
                
                
                $('.carousel').hide();
            },
            error: function (xhr, status, error) {
                console.error('Error fetching filtered contestants:', error);
            }
        });
    }
});

$(document).on('click', '.card, .contestant-card', function () {
    const contestantId = $(this).data('contestant-id');

    
    $.ajax({
        url: 'ajax/fetch_contestant.php',
        type: 'GET',
        data: { id: contestantId },
        success: function (data) {
            const contestant = JSON.parse(data);

            if (contestant.image) {
                
                if($('#modal-image').length != 0){
                    $('#modal-image').attr('src', contestant.image || 'default-placeholder.jpg');
                } else{
                    const contestantModal = $('#contestant-modal').find('.modal-content');
                    console.log(contestantModal);
                    contestantModal.find('.placeholder').replaceWith(
                        `<img src="${contestant.image || 'default-placeholder.jpg'}" id="modal-image" alt="Contestant Image">`
                    );
                }
            } else {
                
                const firstLetter = contestant.name.charAt(0).toUpperCase();
                const modalImageContent = `<div class="placeholder">${firstLetter}</div>`;
                $('#modal-image').replaceWith(modalImageContent);
            }
            
            $('#modal-name').text(contestant.name);
            $('#modal-house').text(contestant.house);
            $('#modal-category').text(contestant.category);
            $('#modal-year').text(contestant.year_first_joined);
            $('#modal-appearances').text(contestant.number_of_appearances);

            
            const awardsList = $('#modal-awards');
            awardsList.empty();
            if (contestant.awards.length > 0) {
                contestant.awards.forEach(award => {
                    awardsList.append(`<li>${award}</li>`);
                });
            } else {
                awardsList.append('<li>No awards available.</li>');
            }

            
            $('#contestant-modal').fadeIn();
            $('#modal-overlay').fadeIn();
        },
        error: function (xhr, status, error) {
            console.error("Error fetching contestant details:", error);
        }
    });
});

    
    
    $('#modal-close').click(function () {
        $('#contestant-modal').fadeOut();
        $('#modal-overlay').fadeOut();
    });
    
    
    $('#modal-overlay').click(function () {
        $('#contestant-modal').fadeOut();
        $('#modal-overlay').fadeOut();
    });

    $('#edit-recent-events-btn').on('click', function () {
        $('#recent-modal').fadeIn().css('display', 'flex');
        $('.recent-modal').find('.image-btn').first().click();
    });

    
    $('#recent-close-modal').on('click', function () {
        $('#recent-modal').fadeOut();
    });

    
    $(window).on('click', function (event) {
        if ($(event.target).is('#recent-modal')) {
            $('#recent-modal').fadeOut();
        }
    }); 
    
    $(document).on('change', '#event-image', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();

            reader.onload = function(event) {
                const imagePreview = `
                    <img src="${event.target.result}" alt="Contestant Image" 
                        class="">
                    <input type="file" id="event-image" name="event-image" accept="image/*">
                `;

                const fileInput = e.target; 
                console.log(fileInput);
                const parent = $(e.target).parent();

                
                
                parent.html(imagePreview);

                
                const newInput = parent.find('#event-image')[0]; 

                
                newInput.files = fileInput.files; 
            };

            reader.readAsDataURL(file);
        } else{
            const originalImageForm = `
                <label for="image" class="block font-medium"><i class="fas fa-image"></i>Recent Media Image:</label>
                <input type="file" id="event-image" name="event-image" accept="image/*">
                <p class="">Please upload a clear image.</p>
            `;
            $(e.target).parent().html(originalImageForm).removeClass('flex-row').addClass('flex-col');

        }
    });
    
    $('.image-btn').on('click', function () {
        
        $('.image-btn').removeClass('active');
        var mediaId = $(this).data('media-id'); 
    
        
        $(this).addClass('active');
    
        
        $('#edit-recent-events-form')[0].reset();
        $('#event-image').val('');
        $('#event-image').trigger('change');
        $('#edit-recent-events-form').css({
            'pointer-events': '',
            'opacity': '',
        });
        $('.disable-recent-form').remove();
    
        
        if (mediaId !== 0) {
            $.ajax({
                url: 'ajax/get_event_media.php', 
                type: 'POST',
                data: { media_id: mediaId },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        
                        $('#event-title').val(response.title);
                        $('#event-description').val(response.description);
    
                        
                        if (response.file_path) {
                            $('#image-container').html(
                                `<img src="${response.file_path}" alt="Contestant Image" 
                                    class="">
                                <span>Upload a new image to replace it.</span>
                                <input type="file" id="event-image" name="event-image" accept="image/*">`
                            );
                        }
                    } else {
                        alert('Failed to fetch media details. Please try again.');
                    }
                },
                error: function () {
                    alert('An error occurred while fetching the media details.');
                },
            });
        }
    });
    

    $('#edit-recent-events-form').on('submit', function(e) {
        var thisForm = $(this);
        e.preventDefault(); 
    
        
        var formData = new FormData(this);
        var mediaId = $('.image-btn.active').data('media-id');
        var imageInput = $('#event-image').val(); 
    
        
        if (!mediaId && !imageInput) {
            alert('Please select an image to upload.');
            return; 
        }
    
        
        if (mediaId !== "0") {
            formData.append('media_id', mediaId); 
        }
    
        
        $.ajax({
            url: 'ajax/save_recent_media.php', 
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                
                var data = JSON.parse(response);
                
                if (data.success) {
                    alert('Event media saved/updated successfully!');
    
                    const recentCarousel = thisForm.closest('.recent-modal').siblings('.container').children('.owl-carousel');
                    
                    var newFilePath = data.file_path ? 'uploads/' + data.file_path.split('/').pop() : '';
                    
                    
                    if (mediaId == "0") {
                        
                        $('.image-btn.active').html(`<img src="${newFilePath}" class="image-btn-img">`);
    
                        
                        var newItem = `<div class="item" id="media-${data.media_id}"><img src="${newFilePath}" alt="Recent Event Image" class="event-image"></div>`;
                        
                        let originalItem = recentCarousel.find('.owl-item:not(.cloned)').filter(function() {
                            return $(this).find('.no-data-message').length === 0;
                        }).children('.item');
                        
                        recentCarousel.replaceWith(`<div class="owl-carousel owl-theme"></div>`);
                        const newRecentCarousel = thisForm.closest('.recent-modal').siblings('.container').children('.owl-carousel');
                        newRecentCarousel.append(originalItem);
                        newRecentCarousel.append(newItem);
                        newRecentCarousel.owlCarousel({
                            margin: 12,
                            items: 1,                      
                            loop: true,                    
                            autoplay: false,                
                            autoplayTimeout: 300,         
                            autoplayHoverPause: true,      
                            dots: true,    
                        });
                        
                    } else {
                        
                        if(data.file_path != null){
                            $('.image-btn.active').html(`<img src="${newFilePath}" class="image-btn-img">`);
                            const owlStage = recentCarousel.find(".owl-stage");
                            const imgElements = owlStage.find(`.item[id='media-${mediaId}']`).children('img');
                            imgElements.each(function() {
                                $(this).attr('src', newFilePath);
                            });
                        }
                    }
    
                    
                    $('#edit-recent-events-form')[0].reset();
                    $('.image-btn').removeClass('active'); 
                    $('#event-image').val('');
                    $('#event-image').trigger('change');
                    $('#edit-recent-events-form').css({
                        'pointer-events': 'none',
                        'opacity': '0.8',
                    });
                    $('.recent-modal-content').append(
                        `<span class="disable-recent-form" style="color: red; font-weight: bold; font-size: 20px;
                            text-align: center; display: block;">
                            <i class="fas fa-ban"></i> Select an Image to edit or add a new one.</span>`
                    );
                } else {
                    alert('An error occurred while saving the media.');
                }
            },
            error: function(xhr, status, error) {
                
                alert('An error occurred while saving the media.');
            }
        });
    });    
});


