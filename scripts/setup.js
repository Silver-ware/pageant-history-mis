const SwalCustom = Swal.mixin({
  didOpen: () => {
    document.documentElement.classList.remove("swal2-height-auto");
    document.body.classList.remove("swal2-height-auto");
  },
});

const sidebarHTML = `
    <div class="w-full excel-result-form flex relative">
        <div id="contestantSidebar" class="w-[20%] overflow-y-auto p-4 border-r relative" style="max-height: 380px;">
            <h2 class="text-lg font-bold mb-4">Added Contestants</h2>
            <button id="toggleCheckboxes" class="absolute top-2 right-2 px-2 py-1 bg-red-600 text-sm text-white rounded-full hover:bg-gray-400">
                &#10004;	
            </button>
            <ul id="contestantList" class="space-y-2">
                <!-- Contestant list dynamically loaded here -->
            </ul>
        </div>
        <button id="deleteSelected" 
                class="hidden absolute bottom-6 right-1/2 w-1/2 bg-red-500 text-white py-2 rounded-lg text-center hover:bg-red-600 shadow-lg"
                style="transform: translateX(50%);">
            Delete Selected
        </button>
        <div id="imageUploadForm" class="p-4 flex-1">
            <form id="uploadImageForm" enctype="multipart/form-data">
                <div id="image-container" class="h-40 border rounded flex flex-col items-center justify-center overflow-hidden">
                    <label for="image" class="block font-medium">Contestant Image</label>
                    <input type="file" id="image" name="image" accept="image/*" 
                        class="w-full p-2 border rounded cursor-pointer">
                    <p class="mt-2 text-sm text-gray-500">Upload a clear image of the contestant.</p>
                </div>
                <input type="hidden" id="selectedContestantId" name="contestant_id">
                <button type="submit" class="mt-4 px-4 py-2 bg-blue-500 text-white rounded">Upload Image</button>
            </form>
        </div>
    </div>
`;

$(document).ready(function () {
  $(document).on("click", ".tab-link", function () {
    $(".tab-link").removeClass("active border-red-600 border-b-4");
    $(".tab-content").addClass("hidden");

    $(this).addClass("active border-red-600 border-b-4");
    let tabId = String($(this).data("id"));
    const activeTabContent = $(".tab-content[data-tab-id='tab-" + tabId + "']");
    activeTabContent.removeClass("hidden");

    if (activeTabContent.find("#uploadImageForm").length != 0) {
      $("#add-contestant").addClass("hidden");
      $(".original-form").addClass("hidden");
      $("#show-form").html(
        '<i class="fas fa-plus mr-2"></i> Add Individual Data'
      );
      $("#show-form").removeClass("hidden");
      $(".excel-result-form").removeClass("hidden");
      activeTabContent.find("#contestantList li:not(.has-image):first").click();
      resetImageUploadForm();
    } else {
      $("#add-contestant").removeClass("hidden");
      $(".original-form").removeClass("hidden");
      $("#show-form").addClass("hidden");
    }

    $("#add-contestant").attr("form", "contestantForm" + tabId);

    const listItem = activeTabContent.find("#contestantList li.active");
    if (listItem.length > 0) {
      listItem.click();
    }
  });

  $(document).on("change", "#image", function (e) {
    const file = e.target.files[0];

    if (file) {
      const reader = new FileReader();

      reader.onload = function (event) {
        const imagePreview = `
                    <div class="h-40 flex items-center justify-center">
                        <img src="${event.target.result}" alt="Contestant Image" 
                            class="max-h-full object-contain rounded">
                    </div>`;

        $(e.target).parent().append(imagePreview);

        $(e.target).attr("hidden", true);
      };

      reader.readAsDataURL(file);
    }
  });

  $("#to-contestants, #backto-contestants").click(function () {
    const isBackButton = $(this).is("#backto-contestants");
    $(".tab-content").addClass("hidden");

    $.ajax({
      url: "ajax/get_events.php",
      type: "GET",
      success: function (response) {
        const noevents = `
              <h2 class="text-center font-bold text-2xl text-red-800">No Events Added!</h2> 
          `;
        if (response === "") {
          $("#tabContent").append(noevents);
          $("#add-contestant").addClass("hidden");
        } else {
          $("#eventTabs").html(response);
          $("#add-contestant").removeClass("hidden");
        }
        $(".tab-link").each(function () {
          const eventId = $(this).data("id");

          const existingTabContent = $("#tabContent").find(
            `.tab-content[data-tab-id="tab-${eventId}"]`
          );

          if (existingTabContent.length === 0) {
            const tabcontents = `
                    <div class="tab-content w-full flex flex-col hidden" data-tab-id="tab-${eventId}">
                    </div>`;
            $("#tabContent").append(tabcontents);
          }
        });
        $(".tab-content:first").removeClass("hidden");
      },
      error: function (xhr, status, error) {
        console.error("Error fetching events:", error);
      },
    });

    const confirmAction = function () {
      $("#step-1").addClass("hidden");
      $("#step-2").removeClass("hidden");
      $("#progress-step-1").addClass("bg-green-500").removeClass("bg-blue-500");
      $("#progress-step-2").addClass("bg-blue-500");

      const checkContestants = function (eventId) {
        return $.ajax({
          url: "ajax/check_contestants.php",
          type: "GET",
          data: { event_id: eventId },
          dataType: "json",
        });
      };

      $("#add-contestant").attr(
        "form",
        "contestantForm" + $(".tab-link:first-child").data("id")
      );
      $(".tab-link").each(function () {
        const eventId = $(this).data("id");

        checkContestants(eventId)
          .then((response) => {
            if (response.hasContestants) {
              loadContestantsForm(eventId);

              var form = $(
                '#step-2 .tab-content[data-tab-id="tab-' + eventId + '"]'
              );
              form.html(sidebarHTML);

              allHaveImages = true;

              loadContestants(eventId, function () {
                const contestantsList = form.find("#contestantList");

                contestantsList.children().each(function () {
                  if (!$(this).hasClass("has-image")) {
                    allHaveImages = false;
                    return false;
                  }
                });
                console.log("State:", eventId, allHaveImages);
                if (allHaveImages) {
                  const imageUploadForm = form.find("#imageUploadForm");
                  imageUploadForm.addClass("opacity-50 pointer-events-none");
                  imageUploadForm.find(":input").prop("disabled", true);

                  if (
                    imageUploadForm.find("#noValidContestantMessage").length ===
                    0
                  ) {
                    imageUploadForm.append(
                      '<p id="noValidContestantMessage" class="text-red-500 mt-4">All contestants already have images uploaded.</p>'
                    );
                  }
                }
              });

              const activeTabContent = $(
                ".tab-content[data-tab-id='tab-" + eventId + "']"
              );

              if (activeTabContent.find("#uploadImageForm").length === 0) {
                $("#add-contestant").removeClass("hidden");
                $("#show-form").addClass("hidden");
              } else {
                $("#show-form").removeClass("hidden");
                $("#add-contestant").addClass("hidden");
              }
            } else {
              loadContestantsForm(eventId, function () {
                $(
                  '#step-2 .tab-content[data-tab-id="tab-' +
                    eventId +
                    '"] .original-form'
                ).removeClass("hidden");
                $(
                  '#step-2 .tab-content[data-tab-id="tab-' +
                    eventId +
                    '"] #excelForm'
                ).removeClass("hidden");
              });
              if ($(this).hasClass(".active")) {
                $("#add-contestant").removeClass("hidden");
              }
            }
          })
          .catch((error) => {
            console.error("Error checking contestants:", error);
          });
      });
    };

    if (isBackButton) {
      $("#step-3").addClass("hidden");
      confirmAction();
    } else {
      showModal(
        "Events Pge Confirmation",
        "Is that all the events you want to save?",
        confirmAction
      );
    }
  });

  $(document).on("click", "#show-form", function () {
    const eventId = $("#eventTabs .tab-link.active").data("id");
    const tabContent = $(".tab-content[data-tab-id='tab-" + eventId + "']");

    if ($(".original-form").hasClass("hidden")) {
      $(".original-form").removeClass("hidden");
      tabContent.find(".excel-result-form").addClass("hidden");
      $("#add-contestant").removeClass("hidden");
      $(this).html(
        '<i class="fas fa-plus mr-2"></i> Add Images to added Contestants.'
      );
    } else {
      $("#add-contestant").addClass("hidden");
      $(".original-form").addClass("hidden");
      tabContent.find(".excel-result-form").removeClass("hidden");
      $(this).html('<i class="fas fa-plus mr-2"></i> Add Individual Data');
    }
  });

  $(document).on("click", "#to-events", function (e) {
    e.preventDefault();
    $("#step-1").removeClass("hidden");
    $("#step-2").addClass("hidden");

    $("#progress-step-1").removeClass("bg-green-500").addClass("bg-blue-500");
    $("#progress-step-2").addClass("bg-blue-500");
  });

  $(document).on("click", "#to-awards", function (e) {
    e.preventDefault();
    showModal(
      "Contestants Page Confirmation",
      "Is that all the contestants you need to save?",
      function () {
        $("#step-2").addClass("hidden");
        $("#step-3").removeClass("hidden");
        $("#progress-step-2")
          .addClass("bg-green-500")
          .removeClass("bg-blue-500");
        $("#progress-step-3").addClass("bg-blue-500");

        $.ajax({
          url: "ajax/get_contestants_by_event.php",
          type: "GET",
          dataType: "html",
          success: function (response) {
            $(".addRewards").html(response);
          },
          error: function (xhr, status, error) {
            console.error("Error fetching contestants:", error);
          },
        });
      }
    );
  });

  $(document).on("click", ".event-title", function () {
    const container = $(this).next(".contestants");
    container.slideToggle();
  });

  $("#finish").click(function (event) {
    event.preventDefault();

    showModal(
      "Awards Page Confirmation",
      "Is that all the awards you want to save?",
      function () {
        window.location.href = "index.php";
      }
    );
  });

  $("#eventForm").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
      url: "ajax/add_event.php",
      method: "POST",
      data: $(this).serialize(),
      success: function (response) {
        SwalCustom.fire("Success", "Event added successfully!", "success");
        $("#eventForm input, #eventForm textarea, #eventForm select").val("");
      },
      error: function () {
        SwalCustom.fire("Error", "Unable to add event.", "error");
      },
    });
  });

  $(document).on("click", ".delete-event-btn", function () {
    const eventId = $(this).data("id");
    const eventRow = $(this).closest("li");
    const tabId = eventRow.find(".tab-link").data("id");
    const tabContent = $(`.tab-content[data-tab-id="tab-${tabId}"]`);
    const tabLinks = $(".tab-link");
    const activeTab = $(".tab-link.active");

    const isActiveTab = activeTab.data("id") === tabId;

    showModal(
      "Delete Event",
      "Are you sure you want to delete this event?",
      function () {
        $.ajax({
          url: "ajax/delete_event.php",
          type: "POST",
          data: { event_id: eventId },
          success: function (response) {
            if (response.trim() === "success") {
              eventRow.remove();
              tabContent.remove();

              if (isActiveTab) {
                tabLinks.first().click();
              }

              SwalCustom.fire(
                "Deleted",
                "Event successfully deleted.",
                "success"
              );
            } else {
              alert("Failed to delete the event. Please try again.");
            }
          },
          error: function () {
            alert("An error occurred while processing your request.");
          },
        });
      }
    );
  });

  $(document).on("click", "#add-contestant", function (e) {
    e.preventDefault();

    const form = document.getElementById($(this).attr("form"));
    const formData = new FormData(form);

    const eventId = $("#eventTabs .tab-link.active").data("id");
    const tabContent = $(".tab-content[data-tab-id='tab-" + eventId + "']");

    const fileInput = tabContent.find(".original-form #image")[0];
    if (!fileInput.files || !fileInput.files[0]) {
      SwalCustom.fire("Error", "Please upload an image.", "error");
      $("#image-container").addClass("border-red-500");
      return;
    }

    if (!eventId) {
      alert("No event selected.");
      return;
    }

    formData.append("event_id", eventId);

    if (fileInput.files && fileInput.files[0]) {
      formData.append("image", fileInput.files[0]);
    }

    $.ajax({
      url: "ajax/add_contestant.php",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        SwalCustom.fire("Success", "Contestant added successfully!", "success");

        if (tabContent.find(".excel-result-form").length != 0) {
          tabContent.find(".excel-result-form").replaceWith(sidebarHTML);
        } else {
          tabContent.append(sidebarHTML);
        }
        tabContent.find(".excel-result-form").addClass("hidden");
        $("#show-form")
          .removeClass("hidden")
          .html(
            '<i class="fas fa-plus mr-2"></i> Add Images to added Contestants.'
          );
        form.reset();
        tabContent.find("#image-container").html(`
                    <label for="image" class="block font-medium">Contestant Image</label>
                    <input type="file" id="image" name="image" accept="image/*" class="w-full p-2 border rounded cursor-pointer">
                    <p class="mt-2 text-sm text-gray-500">Upload a clear image of the contestant.</p>
                `);
        loadContestants(eventId);
      },
      error: function (xhr, status, error) {
        console.error(error);
        SwalCustom.fire("Error", "Unable to add contestant.", "error");
      },
    });
  });

  $(document).on("submit", "#excelForm", function (e) {
    e.preventDefault();

    const formData = new FormData(this);

    const eventId = $("#eventTabs .active").data("id");
    if (!eventId) {
      alert("No event selected.");
      return;
    }
    formData.append("event_id", eventId);

    $.ajax({
      url: "ajax/upload_excel.php",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function (response) {
        SwalCustom.fire("Success", response, "success").then(() => {
          $("#eventTabs .active").addClass("loaded-contestant");

          let activeTabId = $("#eventTabs .active").data("id");

          $(".tab-content[data-tab-id='tab-" + activeTabId + "']").append(
            sidebarHTML
          );
          $(".original-form").addClass("hidden");
          $("#show-form").removeClass("hidden");
          $("#excelForm").addClass("hidden");
          $(
            '#step-2 .tab-content[data-tab-id="tab-' +
              activeTabId +
              '"] #excelForm'
          ).removeClass("hidden");

          $("#add-contestant").addClass("hidden");

          loadContestants(eventId);
        });
      },
      error: function () {
        SwalCustom.fire(
          "Error",
          "An error occurred while uploading the file.",
          "error"
        );
      },
    });
  });

  $(document).on("submit", "#uploadImageForm", function (e) {
    e.preventDefault();

    const fileInput = $(this).find("#image");
    if (!fileInput.val()) {
      SwalCustom.fire("Error", "No image selected!", "error");
      return false;
    }

    const formData = new FormData(this);

    const eventId = $("#eventTabs .active").data("id");
    if (!eventId) {
      alert("No event selected.");
      return;
    }
    formData.append("event_id", eventId);

    const contestantId = $(this).find("#selectedContestantId").val();
    if (!contestantId) {
      SwalCustom.fire("Error", "No contestant selected.", "error");
      return;
    }

    formData.append("contestant_id", contestantId);

    $.ajax({
      url: "ajax/upload_image.php",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function (response) {
        SwalCustom.fire("Success", response, "success");

        resetImageUploadForm();

        console.log("Constestant ID:" + contestantId);
        let currentLi = $("#contestantList li[data-id='" + contestantId + "']");
        console.log(currentLi);
        currentLi.addClass("select-none has-image bg-green-300");

        const nextSibling = currentLi.next();

        if (nextSibling.length && !nextSibling.hasClass("has-image")) {
          nextSibling.trigger("click");
        } else {
          const otherSibling = currentLi.siblings(":not(.has-image)").first();
          if (otherSibling.length) {
            otherSibling.trigger("click");
          } else {
            currentLi
              .removeClass("bg-blue-900")
              .addClass("select-none has-image bg-green-300 text-black");
            console.log('No valid sibling without "has-image" class found.');

            const closestForm = currentLi
              .closest(".w-full")
              .find("#uploadImageForm");

            closestForm.addClass("opacity-50 pointer-events-none");
            closestForm.find(":input").prop("disabled", true);

            if (closestForm.find("#noValidContestantMessage").length === 0) {
              closestForm.append(
                '<p id="noValidContestantMessage" class="text-red-500 mt-4">All contestants already have images uploaded.</p>'
              );
            }
          }
        }
      },
      error: function () {
        SwalCustom.fire(
          "Error",
          "An error occurred while uploading the image.",
          "error"
        );
      },
    });
  });

  $(document).on("click", "#contestantList li", function () {
    const contestantId = $(this).data("id");

    $(this).addClass(
      "bg-blue-900 transform scale-95 transition-all duration-200 text-white"
    );
    var sidebar = $(this).closest("#contestantSidebar");
    var imageUploadForm = sidebar.siblings("#imageUploadForm");

    if ($(this).hasClass("has-image")) {
      imageUploadForm.addClass("opacity-50 pointer-events-none");
      imageUploadForm.find(":input").prop("disabled", true);

      if (imageUploadForm.find("#noValidContestantMessage").length === 1) {
        $("#noValidContestantMessage").replaceWith(
          '<p id="noValidContestantMessage" class="text-green-400 mt-4">This contestant have already an image in the database.</p>'
        );
      } else {
        imageUploadForm.append(
          '<p id="noValidContestantMessage" class="text-green-400 mt-4">This contestant have already an image in the database.</p>'
        );
      }
    } else {
      imageUploadForm.removeClass("opacity-50 pointer-events-none");
      imageUploadForm.find(":input").prop("disabled", false);
      imageUploadForm.find("#noValidContestantMessage").remove();
    }

    $(this)
      .siblings()
      .removeClass(
        "bg-blue-900 transform scale-95 transition-all duration-200 text-white"
      );

    setTimeout(() => {
      $(this).removeClass("transform scale-95");
    }, 200);

    let tabId = $(this).closest(".tab-content").data("tab-id");
    let imageId = $(".tab-content[data-tab-id='" + tabId + "']").find(
      "#selectedContestantId"
    );
    $(".tab-content[data-tab-id='" + tabId + "'] #uploadImageForm")[0].reset();
    $(".tab-content[data-tab-id='" + tabId + "'] #image").val("");
    $(".tab-content[data-tab-id='" + tabId + "'] #image-container").html(`
        <label for="image" class="block font-medium">Contestant Image</label>
        <input type="file" id="image" name="image" accept="image/*" class="w-full p-2 border rounded cursor-pointer">
        <p class="mt-2 text-sm text-gray-500">Upload a clear image of the contestant.</p>
    `);
    imageId.val(contestantId);
    console.log(
      $(".tab-content[data-tab-id='" + tabId + "']")
        .find("#selectedContestantId")
        .val()
    );
  });

  $(".addRewards").on("click", ".add-award-btn", function () {
    var contestant = $(this);
    var contestant_id = $(this).data("contestant-id");

    var award_name = "";

    var select = contestant.closest("tr").find('select[name="award"]');
    var input = contestant.closest("tr").find('input[name="award"]');

    if (select.hasClass("hidden") === false) {
      award_name = select.val();
    } else if (input.hasClass("hidden") === false) {
      award_name = input.val();
    }

    if (award_name) {
      $.ajax({
        url: "ajax/add_award.php",
        method: "POST",
        data: {
          contestant_id: contestant_id,
          award_name: award_name,
        },
        success: function (response) {
          console.log(contestant_id);
          contestant
            .parent()
            .append('<h2 class="my-1 font-semibold">' + award_name + "</h2>");

          $(".add-award-btn").addClass("hidden");
          $('[name="award"]').val("").addClass("hidden");
          $(".show-award-btn").removeClass("hidden");

          SwalCustom.fire("Success", "Award added successfully!", "success");
        },
        error: function () {
          SwalCustom.fire("Error", "Unable to add award.", "error");
        },
      });
    }
  });

  $(document).on("change", 'select[name="award"]', function () {
    var selectedOption = $(this).val();
    var row = $(this).closest("tr");
    var inputField = row.find('input[name="award"');

    if (selectedOption === "Custom Award") {
      $(this).addClass("hidden");
      inputField.removeClass("hidden");
    } else {
      inputField.addClass("hidden");
    }
  });

  $(document).on("click", ".show-award-btn", function (e) {
    var row = $(this).closest("tr");

    $('select[name="award"], input[name="award"], .add-award-btn').each(
      function () {
        $(this).addClass("hidden");
      }
    );
    $(".show-award-btn").each(function () {
      $(this).removeClass("hidden");
    });

    var select = row.find('select[name="award"]');
    select.val("");
    var addButton = row.find(".add-award-btn");

    select.removeClass("hidden");

    addButton.removeClass("hidden");
    $(this).addClass("hidden");
  });

  let isFileInputTriggered = false;

  $(document).on("click", "#excelFile", function (e) {
    if (isFileInputTriggered) return;

    e.preventDefault();

    const title = "Uploading Excel Document Guidelines";
    const message = `
      <table class="w-full border-collapse border border-gray-300 text-left text-sm">
        <thead>
          <tr>
            <th class="border border-gray-300 px-4 py-2 bg-gray-200 font-bold">#</th>
            <th class="border border-gray-300 px-4 py-2 bg-gray-200 font-bold">Guideline</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="border border-gray-300 px-4 py-2">1</td>
            <td class="border border-gray-300 px-4 py-2">The Excel document should have one spreadsheet only.</td>
          </tr>
          <tr>
            <td class="border border-gray-300 px-4 py-2">2</td>
            <td class="border border-gray-300 px-4 py-2">It should have 4 columns only: <b>House</b>, <b>Level</b>, <b>Name</b>, and <b>Category</b>.</td>
          </tr>
          <tr>
            <td class="border border-gray-300 px-4 py-2">3</td>
            <td class="border border-gray-300 px-4 py-2">The order of the columns should be strictly followed.</td>
          </tr>
          <tr>
            <td class="border border-gray-300 px-4 py-2">4</td>
            <td class="border border-gray-300 px-4 py-2">The content for each column must have the correct and appropriate content.</td>
          </tr>
          <tr>
            <td class="border border-gray-300 px-4 py-2">5</td>
            <td class="border border-gray-300 px-4 py-2">Lastly, make sure the spelling is correct.</td>
          </tr>
        </tbody>
      </table>
    `;

    showModal(title, message, function () {
      $("#confirmation-modal").addClass("hidden");
      isFileInputTriggered = true;

      const tabId = $("#eventTabs .active").data("id");
      $(".tab-content[data-tab-id='tab-" + tabId + "']")
        .find("#excelFile")[0]
        .click();

      setTimeout(() => {
        isFileInputTriggered = false;
      }, 100);
    });
  });

  $(document).on("click", "#contestantList li", function (event) {
    if (!$(event.target).is(".contestant-checkbox")) {
      $(this).children(".contestant-checkbox").click();
    }
  });

  $(document).on("click", ".contestant-checkbox", function (event) {
    event.stopPropagation();
  });

  $(document).on("click", "#toggleCheckboxes", function () {
    const contestantList = $(this).siblings("#contestantList");
    contestantList.find("li").each(function () {
      if (!$(this).find(".contestant-checkbox").length) {
        $(this).prepend(
          '<input type="checkbox" class="contestant-checkbox mx-2">'
        );
      } else {
        $(this).find(".contestant-checkbox").remove();
      }
    });

    const deleteSelected = $(this).parent().siblings("#deleteSelected");
    if (deleteSelected.hasClass("hidden")) {
      deleteSelected.removeClass("hidden");
    } else {
      deleteSelected.addClass("hidden");
    }
  });

  $(document).on("click", "#deleteSelected", function () {
    const selectedContestants = [];
    const contestantList = $(this)
      .siblings("#contestantSidebar")
      .find("#contestantList");
    contestantList.find(".contestant-checkbox:checked").each(function () {
      selectedContestants.push($(this).parent().data("id"));
    });

    if (selectedContestants.length === 0) {
      alert("No contestants selected.");
      return;
    }

    $.ajax({
      url: "ajax/delete_batch_contestant.php",
      method: "POST",
      data: { contestant_ids: selectedContestants },
      success: function () {
        $("#contestantList .contestant-checkbox:checked")
          .closest("li")
          .remove();
        contestantList
          .closest(".excel-result-form")
          .siblings(".original-form")
          .find("#excelForm")
          .removeClass("hidden");
        checkContestantList(contestantList);
        SwalCustom.fire(
          "Deleted",
          "Deleted Batch Contestants Successfuly",
          "success"
        );
      },
      error: function (xhr, status, error) {
        console.error(error);
        alert("An error occurred while deleting contestants.");
      },
    });
  });
});

//////////////////////////

function showModal(title, message, onConfirm) {
  $("#modal-title").text(title);
  $("#modal-message").html(message);
  $("#confirmation-modal").removeClass("hidden");

  $("#modal-cancel")
    .off("click")
    .on("click", function () {
      $("#confirmation-modal").addClass("hidden");
    });

  $("#modal-confirm")
    .off("click")
    .on("click", function () {
      $("#confirmation-modal").addClass("hidden");
      onConfirm();
    });
}

function resetImageUploadForm() {
  $("#tabContent .tab-content:visible #uploadImageForm")[0].reset();

  $("#tabContent .tab-content:visible #image").val("");

  $("#tabContent .tab-content:visible #image-container").html(`
      <label for="image" class="block font-medium">Contestant Image</label>
      <input type="file" id="image" name="image" accept="image/*" class="w-full p-2 border rounded cursor-pointer">
      <p class="mt-2 text-sm text-gray-500">Upload a clear image of the contestant.</p>
  `);
}

function loadContestants(tabId, callback = null) {
  const eventId = tabId;

  $.ajax({
    url: "ajax/get_contestants.php",
    type: "GET",
    data: { event_id: eventId },
    success: function (data) {
      const tabContent = $(
        "#tabContent .tab-content[data-tab-id='tab-" + eventId + "']"
      );
      const contestantList = tabContent.find("#contestantList");
      contestantList.html(data);

      contestantList.find("li:not(.has-image):first").trigger("click");

      if (typeof callback === "function") {
        callback(tabContent, contestantList);
      }
    },
    error: function () {
      SwalCustom.fire("Error", "Unable to fetch contestants.", "error");
    },
  });
}

function loadContestantsForm(tabId, callback = null) {
  const contentDataId = tabId;
  $("#step-1").addClass("hidden");
  $("#step-2").removeClass("hidden");
  $("#progress-step-1").addClass("bg-green-500").removeClass("bg-blue-500");
  $("#progress-step-2").addClass("bg-blue-500");

  $.ajax({
    url: "ajax/get_forms.php",
    type: "GET",
    data: { event_id: tabId },
    success: function (tabContent) {
      const $incomingContent = $(tabContent);

    //   console.log("SS", contentDataId);

      console.log(
        $("#tabContent").find(
          ".tab-content[data-tab-id='" + contentDataId + "']"
        )
      );
      $("#tabContent")
        .find(".tab-content[data-tab-id='tab-" + contentDataId + "']")
        .append($incomingContent);

      $(".tab-content:first").removeClass("hidden");

      if (typeof callback === "function") {
        callback();
      }
    },
    error: function (xhr, status, error) {
      console.error("Error loading content for tab:", error);
    },
  });
}

function checkContestantList(parentList) {
  const $contestantList = $(parentList);
  var deleteBatchbtn = $contestantList.parent().siblings("#deleteSelected");

  if ($contestantList.children().length === 0) {
    console.log("Contestant list is empty. Taking action...");
    deleteBatchbtn.addClass("hidden");
    $(this).closest(".original-form").find("#excelForm").removeClass("hidden");
    handleEmptyList($contestantList);
  } else {
    console.log("Contestant list has items.");
  }
}

function handleEmptyList($list) {
  const $message = $("<li>")
    .text("No contestants found. Add a contestant!")
    .addClass("text-gray-500 italic");
  $list.append($message);
}
