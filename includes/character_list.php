<!-- Container for the Saved Characters panel -->
<div class="panel">
  <!-- Title section of the Saved Characters panel -->
  <div class="panelTitle">SAVED CHARACTERS</div>

  <!-- Body section that contains search, list, and helper text -->
  <div class="panelBody">
    <!-- Text input that allows the user to search characters by name -->
    <input id="characterSearch" class="input" type="text" placeholder="Search name">

    <!-- Container where the list of saved characters is dynamically injected -->
    <div id="characterList" class="list"></div>

    <!-- Hint text explaining how to interact with the character list -->
    <div class="hint">
      Use Select to set your active character. Use Edit or Delete to manage it.
    </div>
  </div>
</div>

<!-- Overlay that appears when the user is asked to confirm a delete action -->
<div id="deleteOverlay" class="overlay hidden">
  <!-- Modal container that holds the delete confirmation content -->
  <div class="confirmModal">
    <!-- Top bar of the confirmation modal -->
    <div class="confirmTop">
      <!-- Title text for the delete confirmation -->
      <div class="confirmTitle">Confirm Delete</div>
      <!-- Button that closes the confirmation modal -->
      <button id="deleteCloseX" type="button" class="modalClose">X</button>
    </div>

    <!-- Main body of the confirmation modal -->
    <div class="confirmBody">
      <!-- Confirmation message that includes the selected character name -->
      <div class="confirmText">
        Are you sure you want to delete <span id="deleteName" class="confirmName"></span>
      </div>

      <!-- Action buttons for confirming or cancelling the delete -->
      <div class="confirmActions">
        <!-- Button that cancels the delete operation and closes the modal -->
        <button id="deleteCancel" type="button" class="btn blue">CANCEL</button>
        <!-- Button that confirms deletion of the selected character -->
        <button id="deleteConfirm" type="button" class="redBtn">DELETE</button>
      </div>
    </div>
  </div>
</div>