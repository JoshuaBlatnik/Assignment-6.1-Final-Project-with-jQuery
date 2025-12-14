<!-- Overlay that covers the screen when creating or editing a character -->
<div id="createOverlay" class="overlay hidden">
  <!-- Main modal container that holds the form -->
  <div class="modal">

    <!-- Top section of the modal with title and close button -->
    <div class="modalTop">
      <!-- Title text for the modal, updated dynamically for create or edit mode -->
      <div class="modalTitle">Create New Character</div>
      <!-- Button that closes the modal -->
      <button id="createClose" type="button" class="modalClose">X</button>
    </div>

    <!-- Body section of the modal that contains the form -->
    <div class="modalBody">

      <!-- Section that visually represents the character photo area -->
      <div class="photoWrap">
        <!-- Section label for the image area -->
        <div class="sectionRed">IMAGE</div>
        <!-- Container that visually holds the photo placeholder -->
        <div class="photoBox">
          <!-- Centers the placeholder content within the photo box -->
          <div class="photoCenter">
            <!-- Icon placeholder for a photo -->
            <div class="photoIcon"></div>
            <!-- Text indicating where a civilian photo would appear -->
            <div class="photoText">CIVILIAN PHOTO</div>
          </div>
        </div>
      </div>

      <!-- Section header for the civilian information form -->
      <div class="sectionRed">CIVILIAN INFORMATION</div>

      <!-- Grid layout container for the form fields -->
      <div class="formGrid">

        <!-- Field container for first name -->
        <div class="field">
          <!-- Label for the first name input -->
          <div class="fieldLabel">FIRST</div>
          <!-- Input field for entering the first name -->
          <input id="cc_first" class="fieldInput" type="text">
        </div>

        <!-- Field container for last name -->
        <div class="field">
          <!-- Label for the last name input -->
          <div class="fieldLabel">LAST</div>
          <!-- Input field for entering the last name -->
          <input id="cc_last" class="fieldInput" type="text">
        </div>

        <!-- Field container for middle initial -->
        <div class="field small">
          <!-- Label for the middle initial input -->
          <div class="fieldLabel">M.I.</div>
          <!-- Input field for entering a single character middle initial -->
          <input id="cc_mi" class="fieldInput" type="text" maxlength="1">
        </div>

        <!-- Field container for date of birth -->
        <div class="field">
          <!-- Label for the date of birth input -->
          <div class="fieldLabel">DOB</div>
          <!-- Date picker input for selecting date of birth -->
          <input id="cc_dob" class="fieldInput" type="date">
        </div>

        <!-- Field container for calculated age -->
        <div class="field">
          <!-- Label for the age field -->
          <div class="fieldLabel">AGE</div>
          <!-- Read only input that displays the calculated age -->
          <input id="cc_age" class="fieldInput" type="text" readonly>
        </div>

        <!-- Field container for sex selection -->
        <div class="field">
          <!-- Label for the sex select input -->
          <div class="fieldLabel">SEX</div>
          <!-- Dropdown for selecting sex -->
          <select id="cc_sex" class="fieldInput">
            <option value=""></option>
            <option value="M">M</option>
            <option value="F">F</option>
            <option value="X">X</option>
          </select>
        </div>

        <!-- Field container for alias information -->
        <div class="field wide">
          <!-- Label for alias input -->
          <div class="fieldLabel">A.K.A. (FORMER KNOWN ALIAS)</div>
          <!-- Input field for entering an alias -->
          <input id="cc_aka" class="fieldInput" type="text">
        </div>

        <!-- Field container for residence information -->
        <div class="field wide2">
          <!-- Label for residence input -->
          <div class="fieldLabel">RESIDENCE</div>
          <!-- Input field for entering residence -->
          <input id="cc_residence" class="fieldInput" type="text">
        </div>

        <!-- Field container for zip code -->
        <div class="field">
          <!-- Label for zip code input -->
          <div class="fieldLabel">ZIP CODE</div>
          <!-- Input field for entering zip code -->
          <input id="cc_zip" class="fieldInput" type="text">
        </div>

        <!-- Field container for occupation -->
        <div class="field wide2">
          <!-- Label for occupation input -->
          <div class="fieldLabel">OCCUPATION</div>
          <!-- Input field for entering occupation -->
          <input id="cc_job" class="fieldInput" type="text">
        </div>

        <!-- Field container for height -->
        <div class="field">
          <!-- Label for height input -->
          <div class="fieldLabel">HEIGHT</div>
          <!-- Input field for entering height -->
          <input id="cc_height" class="fieldInput" type="text">
        </div>

        <!-- Field container for weight -->
        <div class="field">
          <!-- Label for weight input -->
          <div class="fieldLabel">WEIGHT</div>
          <!-- Input field for entering weight -->
          <input id="cc_weight" class="fieldInput" type="text">
        </div>

        <!-- Field container for skin tone -->
        <div class="field">
          <!-- Label for skin tone select -->
          <div class="fieldLabel">SKIN TONE</div>
          <!-- Dropdown for selecting skin tone -->
          <select id="cc_skin" class="fieldInput">
            <option value=""></option>
            <option>Light</option>
            <option>Medium</option>
            <option>Dark</option>
          </select>
        </div>

        <!-- Field container for hair color -->
        <div class="field">
          <!-- Label for hair color select -->
          <div class="fieldLabel">HAIR COLOR</div>
          <!-- Dropdown for selecting hair color -->
          <select id="cc_hair" class="fieldInput">
            <option value=""></option>
            <option>Black</option>
            <option>Brown</option>
            <option>Blonde</option>
            <option>Red</option>
            <option>Gray</option>
            <option>White</option>
          </select>
        </div>

        <!-- Field container for eye color -->
        <div class="field">
          <!-- Label for eye color select -->
          <div class="fieldLabel">EYE COLOR</div>
          <!-- Dropdown for selecting eye color -->
          <select id="cc_eye" class="fieldInput">
            <option value=""></option>
            <option>Brown</option>
            <option>Blue</option>
            <option>Green</option>
            <option>Gray</option>
            <option>Hazel</option>
          </select>
        </div>

        <!-- Field container for emergency contact name -->
        <div class="field wide2">
          <!-- Label for emergency contact name -->
          <div class="fieldLabel">EMERGENCY CONTACT</div>
          <!-- Input field for entering emergency contact name -->
          <input id="cc_em_name" class="fieldInput" type="text">
        </div>

        <!-- Field container for emergency contact relationship -->
        <div class="field wide2">
          <!-- Label for emergency contact relationship -->
          <div class="fieldLabel">RELATIONSHIP</div>
          <!-- Input field for entering relationship -->
          <input id="cc_em_rel" class="fieldInput" type="text">
        </div>

        <!-- Field container for emergency contact phone number -->
        <div class="field wide2">
          <!-- Label for emergency contact phone number -->
          <div class="fieldLabel">CONTACT NUMBER</div>
          <!-- Input field for entering phone number -->
          <input id="cc_em_phone" class="fieldInput" type="text">
        </div>

      </div>

      <!-- Bottom section of the modal that contains the submit button -->
      <div class="modalBottom">
        <!-- Button used to add a new character or save changes when editing -->
        <button id="cc_add_btn" type="button" class="addBtn">ADD CHARACTER</button>
      </div>

    </div>

  </div>
</div>