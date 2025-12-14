<!-- Top navigation bar that stays at the top of the page -->
<div class="topbar">
  <!-- Branding section on the left side of the top bar -->
  <div class="brand">
    <!-- Displays the main application name -->
    GARCIA UNDERGROUND
    <!-- Highlights the CAD portion of the brand in red -->
    <span class="brandRed">CAD</span>
  </div>

  <!-- Container for controls and navigation buttons on the right -->
  <div class="topControls">
    <!-- Dropdown that displays the currently selected active character -->
    <select id="selectedCharacterTab" class="characterSelect">
      <!-- Default option shown when no character is selected -->
      <option id="selectedCharacterOption">Selected Character</option>
    </select>

    <!-- Button that opens and closes the Saved Characters panel -->
    <button id="btnCharacters" type="button" class="btn teal">SAVED CHARACTERS</button>

    <!-- Button that opens the Create New Character modal -->
    <button id="btnCreate" type="button" class="btn orange">NEW CHARACTER</button>

    <!-- Placeholder button for future Records functionality -->
    <button type="button" class="btn blue">RECORDS</button>

    <!-- Placeholder button for future DMV functionality -->
    <button type="button" class="btn orange">DMV</button>
  </div>
</div>