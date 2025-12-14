// Waits until the HTML document has fully loaded before running any jQuery code.
$(document).ready(function () {

  // Stores whether the Saved Characters panel is currently open.
  let savedCharactersOpen = false;

  // Stores the character id that the user is about to delete, until they confirm.
  let pendingDeleteId = null;

  // Converts unsafe characters into safe HTML so user data cannot break the page.
  function esc(text) {
    // Forces the value into a string so it can be safely processed.
    return String(text)
      // Replaces ampersands first to avoid double encoding later.
      .replaceAll("&", "&amp;")
      // Replaces less than signs to prevent HTML tag injection.
      .replaceAll("<", "&lt;")
      // Replaces greater than signs to prevent HTML tag injection.
      .replaceAll(">", "&gt;")
      // Replaces double quotes to prevent breaking HTML attributes.
      .replaceAll('"', "&quot;")
      // Replaces single quotes to prevent breaking HTML attributes.
      .replaceAll("'", "&#039;");
  }

  // Loads the full list of characters from the database using a GET request.
  function apiGetCharacters(done) {
    // Requests JSON from the API and includes a timestamp to avoid caching.
    $.getJSON("api/character.php", { ts: Date.now() }, function (res) {
      // Checks that a response exists and the API reports success.
      if (res && res.ok) {
        // Stores the character list globally so other functions can use it.
        window.GU_CHARACTERS = res.characters || [];
        // Calls the callback with true to indicate success.
        done(true);
        // Stops here because the request was successful.
        return;
      }
      // Calls the callback with false to indicate failure.
      done(false);
    // Runs if the request fails at the network or server level.
    }).fail(function () {
      // Calls the callback with false because the request failed.
      done(false);
    });
  }

  // Loads one character record from the database using the provided id.
  function apiGetCharacter(id, done) {
    // Requests JSON from the API and includes the character id plus a timestamp to avoid caching.
    $.getJSON("api/character.php", { id: id, ts: Date.now() }, function (res) {
      // Checks that the response exists and the API reports success.
      if (res && res.ok) {
        // Calls the callback with success and returns the character object.
        done(true, res.character);
        // Stops here because the request was successful.
        return;
      }
      // Calls the callback with failure and no character data.
      done(false, null);
    // Runs if the request fails at the network or server level.
    }).fail(function () {
      // Calls the callback with failure and no character data.
      done(false, null);
    });
  }

  // Sends a create request to the API to insert a new character into the database.
  function apiCreateCharacter(data, done) {
    // Adds the action field so the single endpoint knows this is a create request.
    data.action = "create";
    // Sends a POST request with the form data to the API.
    $.post("api/character.php", data, function (res) {
      // Calls the callback with a boolean success value and the full response.
      done(!!(res && res.ok), res);
    // Forces jQuery to parse the response as JSON.
    }, "json").fail(function () {
      // Calls the callback with failure if the request fails.
      done(false, null);
    });
  }

  // Sends an update request to the API to modify an existing character in the database.
  function apiUpdateCharacter(data, done) {
    // Adds the action field so the single endpoint knows this is an update request.
    data.action = "update";
    // Sends a POST request with the form data to the API.
    $.post("api/character.php", data, function (res) {
      // Calls the callback with a boolean success value and the full response.
      done(!!(res && res.ok), res);
    // Forces jQuery to parse the response as JSON.
    }, "json").fail(function () {
      // Calls the callback with failure if the request fails.
      done(false, null);
    });
  }

  // Sends a delete request to the API to remove a character by id.
  function apiDeleteCharacter(id, done) {
    // Sends a POST request including the delete action and the character id.
    $.post("api/character.php", { action: "delete", id: id }, function (res) {
      // Calls the callback with a boolean success value and the full response.
      done(!!(res && res.ok), res);
    // Forces jQuery to parse the response as JSON.
    }, "json").fail(function () {
      // Calls the callback with failure if the request fails.
      done(false, null);
    });
  }

  // Updates the Selected Character option text in the top dropdown.
  function setSelectedCharacterTab(name) {
    // Sets the option label to the character name or the default text if no name is provided.
    $("#selectedCharacterOption").text(name ? name : "Selected Character");
  }

  // Builds and displays the Saved Characters list based on the search filter text.
  function renderCharacterList(filterText) {
    // Reads the cached character list, or uses an empty list if none exists.
    const list = window.GU_CHARACTERS || [];
    // Normalizes the search text by trimming it and converting it to lowercase.
    const q = String(filterText || "").trim().toLowerCase();
    // Creates a string that will become the HTML for the list.
    let html = "";

    // Filters the list so only matching names are shown.
    const filtered = list.filter(function (c) {
      // Builds the full name and normalizes it for comparison.
      const full = (String(c.first) + " " + String(c.last)).toLowerCase();
      // Shows all records when the search query is empty, otherwise checks for matches.
      return q.length === 0 || full.includes(q);
    });

    // Shows a message if nothing matched the search filter.
    if (filtered.length === 0) {
      // Sets HTML to a simple message explaining there are no results.
      html = "<div class='hint'>No characters found.</div>";
    } else {
      // Loops through each character and builds one row per character.
      filtered.forEach(function (c) {
        // Builds the full display name for this character.
        const fullName = String(c.first) + " " + String(c.last);
        // Uses the DOB if it exists, otherwise uses an empty string.
        const dobText = c.dob ? String(c.dob) : "";

        // Adds the row container and stores the character id in a data attribute.
        html +=
          "<div class='listItemRow' data-id='" + esc(c.id) + "'>" +
            // Adds the left side info block.
            "<div class='rowInfo'>" +
              // Adds the character name line.
              "<div class='rowName'><strong>" + esc(fullName) + "</strong></div>" +
              // Adds the DOB line.
              "<div class='rowSub'>DOB: " + esc(dobText) + "</div>" +
            "</div>" +
            // Adds the right side action buttons.
            "<div class='rowActions'>" +
              // Adds a Select button that stores the character name and id.
              "<button type='button' class='miniBtn teal actSelect' data-id='" + esc(c.id) + "' data-name='" + esc(fullName) + "'>SELECT</button>" +
              // Adds an Edit button that stores the character id.
              "<button type='button' class='miniBtn orange actEdit' data-id='" + esc(c.id) + "'>EDIT</button>" +
              // Adds a Delete button that stores the character id and name.
              "<button type='button' class='miniBtn red actDelete' data-id='" + esc(c.id) + "' data-name='" + esc(fullName) + "'>DELETE</button>" +
            "</div>" +
          "</div>";
      });
    }

    // Inserts the built HTML into the list container on the page.
    $("#characterList").html(html);
  }

  // Closes the delete confirmation overlay and clears the pending delete id.
  function closeDeleteOverlay() {
    // Resets the pending delete id because the delete flow is no longer active.
    pendingDeleteId = null;
    // Hides the overlay by adding the hidden class.
    $("#deleteOverlay").addClass("hidden");
  }

  // Loads the Saved Characters UI and wires up its events.
  function openSavedCharactersMenu() {
    // Loads the saved characters panel HTML into the menu container.
    $("#menuArea").load("includes/character_list.php", function () {

      // Ensures the delete overlay is hidden when the panel first opens.
      $("#deleteOverlay").addClass("hidden");

      // Clears any previous pending delete id.
      pendingDeleteId = null;

      // Requests the character list from the API.
      apiGetCharacters(function (ok) {
        // Shows an error message if the API failed.
        if (!ok) {
          // Replaces the list area with a failure message.
          $("#characterList").html("<div class='hint'>Could not load characters.</div>");
          // Stops here because there is no data to render.
          return;
        }
        // Renders the list with no search filter applied.
        renderCharacterList("");
      });

      // Removes any previous input handler and attaches a new one to the search field.
      $("#characterSearch").off("input").on("input", function () {
        // Renders the list based on the current search box value.
        renderCharacterList($(this).val());
      });

      // Removes previous click handlers and attaches a delegated handler for the Select button.
      $("#characterList").off("click").on("click", ".actSelect", function () {
        // Reads the stored character name from the clicked button.
        const name = $(this).data("name");
        // Updates the Selected Character label using the chosen name.
        setSelectedCharacterTab(name);
      });

      // Attaches a delegated handler for the Edit button clicks.
      $("#characterList").on("click", ".actEdit", function () {
        // Reads the stored character id from the clicked button.
        const id = $(this).data("id");
        // Opens the edit modal for this character id.
        openEditCharacterModal(id);
      });

      // Attaches a delegated handler for the Delete button clicks.
      $("#characterList").on("click", ".actDelete", function () {
        // Reads the stored character id from the clicked button.
        const id = $(this).data("id");
        // Reads the stored character name from the clicked button.
        const name = $(this).data("name");
        // Stores the id so we know which character to delete after confirmation.
        pendingDeleteId = id;
        // Displays the character name in the confirmation dialog.
        $("#deleteName").text(name);
        // Shows the delete confirmation overlay.
        $("#deleteOverlay").removeClass("hidden");
      });

      // Wires the top right X button to close the delete overlay.
      $("#deleteCloseX").off("click").on("click", function () {
        // Closes the delete overlay and clears state.
        closeDeleteOverlay();
      });

      // Wires the cancel button to close the delete overlay.
      $("#deleteCancel").off("click").on("click", function () {
        // Closes the delete overlay and clears state.
        closeDeleteOverlay();
      });

      // Closes the delete overlay when the user clicks outside the confirmation box.
      $("#deleteOverlay").off("click").on("click", function (e) {
        // Checks if the click was on the overlay background itself.
        if (e.target.id === "deleteOverlay") {
          // Closes the overlay because the user clicked outside the modal content.
          closeDeleteOverlay();
        }
      });

      // Wires the delete confirmation button to perform the actual delete.
      $("#deleteConfirm").off("click").on("click", function () {
        // Stops if no character id is waiting to be deleted.
        if (!pendingDeleteId) return;

        // Calls the API to delete the selected character id.
        apiDeleteCharacter(pendingDeleteId, function (ok, res) {
          // Shows an alert if the delete failed.
          if (!ok) {
            // Uses the server error message when available.
            alert(res && res.error ? res.error : "Delete failed");
            // Stops here because the delete did not succeed.
            return;
          }

          // Closes the delete overlay after a successful delete.
          closeDeleteOverlay();

          // Reloads the character list so the deleted character disappears.
          apiGetCharacters(function (ok2) {
            // Shows an error if the refresh call failed.
            if (!ok2) {
              // Replaces the list area with a refresh failure message.
              $("#characterList").html("<div class='hint'>Could not refresh list.</div>");
              // Stops here because there is no data to show.
              return;
            }
            // Re-renders the list using the current search filter value.
            renderCharacterList($("#characterSearch").val());
          });
        });
      });

    });
  }

  // Closes the Saved Characters panel and resets its open state.
  function closeSavedCharactersMenu() {
    // Clears the menu container so the panel disappears.
    $("#menuArea").html("");
    // Updates the state so future clicks know the panel is closed.
    savedCharactersOpen = false;
  }

  // Calculates age based on a date string in the browser.
  function calcAgeFromDate(value) {
    // Returns an empty string when there is no date.
    if (!value) return "";
    // Creates a Date object from the input value.
    const d = new Date(value);
    // Returns an empty string if the date is not valid.
    if (Number.isNaN(d.getTime())) return "";
    // Gets the current date for comparison.
    const now = new Date();
    // Estimates age based on the year difference.
    let age = now.getFullYear() - d.getFullYear();
    // Computes the month difference to determine if the birthday has passed this year.
    const m = now.getMonth() - d.getMonth();
    // Decreases age when the birthday has not occurred yet this year.
    if (m < 0 || (m === 0 && now.getDate() < d.getDate())) age--;
    // Prevents negative ages if a future date was entered.
    if (age < 0) age = 0;
    // Returns the computed age as a string for display.
    return String(age);
  }

  // Reads all form inputs and returns them as a plain object.
  function collectFormData() {
    // Returns an object where each property matches a database field.
    return {
      first: $("#cc_first").val().trim(),
      last: $("#cc_last").val().trim(),
      mi: $("#cc_mi").val().trim(),
      dob: $("#cc_dob").val(),
      sex: $("#cc_sex").val(),
      aka: $("#cc_aka").val().trim(),
      residence: $("#cc_residence").val().trim(),
      zip: $("#cc_zip").val().trim(),
      occupation: $("#cc_job").val().trim(),
      height: $("#cc_height").val().trim(),
      weight: $("#cc_weight").val().trim(),
      skin_tone: $("#cc_skin").val(),
      hair_color: $("#cc_hair").val(),
      eye_color: $("#cc_eye").val(),
      em_contact: $("#cc_em_name").val().trim(),
      em_relationship: $("#cc_em_rel").val().trim(),
      em_phone: $("#cc_em_phone").val().trim()
    };
  }

  // Writes a character object into the edit form fields so the form is prefilled.
  function fillFormFromCharacter(c) {
    // Fills the first name field, or uses an empty string if missing.
    $("#cc_first").val(c.first || "");
    // Fills the last name field, or uses an empty string if missing.
    $("#cc_last").val(c.last || "");
    // Fills the middle initial field, or uses an empty string if missing.
    $("#cc_mi").val(c.mi || "");
    // Fills the date of birth field, or uses an empty string if missing.
    $("#cc_dob").val(c.dob || "");
    // Fills the sex field, or uses an empty string if missing.
    $("#cc_sex").val(c.sex || "");
    // Fills the alias field, or uses an empty string if missing.
    $("#cc_aka").val(c.aka || "");
    // Fills the residence field, or uses an empty string if missing.
    $("#cc_residence").val(c.residence || "");
    // Fills the zip field, or uses an empty string if missing.
    $("#cc_zip").val(c.zip || "");
    // Fills the occupation field, or uses an empty string if missing.
    $("#cc_job").val(c.occupation || "");
    // Fills the height field, or uses an empty string if missing.
    $("#cc_height").val(c.height || "");
    // Fills the weight field, or uses an empty string if missing.
    $("#cc_weight").val(c.weight || "");
    // Fills the skin tone field, or uses an empty string if missing.
    $("#cc_skin").val(c.skin_tone || "");
    // Fills the hair color field, or uses an empty string if missing.
    $("#cc_hair").val(c.hair_color || "");
    // Fills the eye color field, or uses an empty string if missing.
    $("#cc_eye").val(c.eye_color || "");
    // Fills the emergency contact name field, or uses an empty string if missing.
    $("#cc_em_name").val(c.em_contact || "");
    // Fills the emergency relationship field, or uses an empty string if missing.
    $("#cc_em_rel").val(c.em_relationship || "");
    // Fills the emergency phone field, or uses an empty string if missing.
    $("#cc_em_phone").val(c.em_phone || "");
    // Calculates and fills the age field based on the DOB.
    $("#cc_age").val(calcAgeFromDate(c.dob || ""));
  }

  // Wires up the standard close behavior for the create or edit modal.
  function wireModalClose() {
    // Removes previous click handlers and wires the close button.
    $("#createClose").off("click").on("click", function () {
      // Hides the overlay so the modal disappears.
      $("#createOverlay").addClass("hidden");
      // Clears the menu area so the modal HTML is removed.
      $("#menuArea").html("");
    });

    // Removes previous click handlers and wires clicking outside the modal to close it.
    $("#createOverlay").off("click").on("click", function (e) {
      // Checks if the click happened on the overlay background.
      if (e.target.id === "createOverlay") {
        // Triggers the same close logic as the close button.
        $("#createClose").trigger("click");
      }
    });

    // Removes previous input handlers and wires DOB changes to update the age field.
    $("#cc_dob").off("input").on("input", function () {
      // Sets the age field based on the selected DOB.
      $("#cc_age").val(calcAgeFromDate($(this).val()));
    });
  }

  // Opens the Create Character modal and wires the save behavior for inserts.
  function openCreateCharacterModal() {
    // Loads the create modal HTML into the menu area.
    $("#menuArea").load("includes/character_create.php", function () {
      // Shows the modal overlay so the user can see it.
      $("#createOverlay").removeClass("hidden");
      // Sets the modal title for create mode.
      $("#create_modal_title_text").text("Create New Character");
      // Sets the button text for create mode.
      $("#cc_add_btn").text("ADD CHARACTER");

      // Wires the common close and DOB behavior.
      wireModalClose();

      // Wires the save button for create mode.
      $("#cc_add_btn").off("click").on("click", function () {
        // Collects the form values into an object.
        const data = collectFormData();

        // Validates that the required first name field is provided.
        if (!data.first || !data.last) {
          // Shows an alert so the user knows what is missing.
          alert("First and last are required");
          // Stops here because the form is invalid.
          return;
        }

        // Calls the API to create the character in the database.
        apiCreateCharacter(data, function (ok, res) {
          // Shows an error if the API did not succeed.
          if (!ok) {
            // Displays the server error message when available.
            alert(res && res.error ? res.error : "Save failed");
            // Stops here because the save did not succeed.
            return;
          }

          // Closes the modal after a successful create.
          $("#createClose").trigger("click");
        });
      });
    });
  }

  // Opens the Edit Character modal, preloads the character, and wires update behavior.
  function openEditCharacterModal(id) {
    // Loads the same modal HTML that is used for creating characters.
    $("#menuArea").load("includes/character_create.php", function () {
      // Shows the modal overlay so the user can see it.
      $("#createOverlay").removeClass("hidden");
      // Sets the modal title for edit mode.
      $("#create_modal_title_text").text("Edit Character");
      // Sets the button text for edit mode.
      $("#cc_add_btn").text("SAVE CHANGES");

      // Wires the common close and DOB behavior.
      wireModalClose();

      // Loads the existing character data so the form can be prefilled.
      apiGetCharacter(id, function (ok, character) {
        // Shows an error if the character could not be loaded.
        if (!ok || !character) {
          // Alerts the user that the record could not be loaded.
          alert("Could not load character");
          // Stops here because there is no data to fill.
          return;
        }
        // Prefills the form fields with the loaded character data.
        fillFormFromCharacter(character);
      });

      // Wires the save button for edit mode.
      $("#cc_add_btn").off("click").on("click", function () {
        // Collects the latest form values into an object.
        const data = collectFormData();
        // Adds the id so the API knows which record to update.
        data.id = String(id);

        // Validates that required fields are present.
        if (!data.first || !data.last) {
          // Alerts the user when required fields are missing.
          alert("First and last are required");
          // Stops here because the form is invalid.
          return;
        }

        // Calls the API to update the character in the database.
        apiUpdateCharacter(data, function (ok, res) {
          // Shows an error message if the update failed.
          if (!ok) {
            // Uses the server error message when available.
            alert(res && res.error ? res.error : "Update failed");
            // Stops here because the update did not succeed.
            return;
          }

          // Closes the modal after a successful update.
          $("#createClose").trigger("click");

          // Refreshes the Saved Characters panel if it is currently open.
          if (savedCharactersOpen) {
            // Reopens the menu to reload the updated list from the database.
            openSavedCharactersMenu();
          }
        });
      });
    });
  }

  // Wires the Saved Characters button to toggle the menu open and closed.
  $("#btnCharacters").on("click", function () {
    // Closes the menu if it is already open.
    if (savedCharactersOpen) {
      // Runs the close logic for the menu.
      closeSavedCharactersMenu();
    } else {
      // Opens the menu if it is currently closed.
      openSavedCharactersMenu();
      // Updates the state so the next click can close it.
      savedCharactersOpen = true;
    }
  });

  // Wires the New Character button to open the create modal.
  $("#btnCreate").on("click", function () {
    // Resets the saved menu open state because the menu area will be reused for the modal.
    savedCharactersOpen = false;
    // Opens the create modal for adding a new character.
    openCreateCharacterModal();
  });

});