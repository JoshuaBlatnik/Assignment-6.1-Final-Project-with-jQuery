<?php
// Starts or resumes a PHP session so session data can be used on this page.
session_start();

// Stores the company name used for the page title and branding.
$company = "Garcia Underground CAD";

// Defines a helper function to safely escape output to prevent HTML injection.
function esc($v)
{
  // Converts the value to a string and escapes special characters for safe HTML output.
  return htmlspecialchars((string)$v, ENT_QUOTES, "UTF 8");
}
?>
<!doctype html>
<html lang="en">
<head>
  <!-- Declares the character encoding so text renders correctly. -->
  <meta charset="utf 8">

  <!-- Makes the layout scale correctly on different screen sizes. -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Sets the browser tab title using the escaped company name. -->
  <title><?php echo esc($company); ?> Civilian</title>

  <!-- Loads the CSS file that styles the civilian page. -->
  <link rel="stylesheet" href="styles/civilian.css">

  <!-- Loads the jQuery library so the page can use jQuery functions. -->
  <script src="https://code.jquery.com/jquery.min.js"></script>

  <!-- Creates a global array used by the JavaScript to store loaded characters. -->
  <script>
    window.GU_CHARACTERS = [];
  </script>

  <!-- Loads the civilian JavaScript file that controls the page UI and API calls. -->
  <script src="js/civilian.js"></script>
</head>

<body>

  <!-- Includes the shared top header navigation bar for this page. -->
  <?php include "includes/header.php"; ?>

  <!-- Wraps the main page content area. -->
  <main class="page">
    <!-- This container is where menus and modals are dynamically loaded by jQuery. -->
    <div id="menuArea"></div>
  </main>

  <!-- Displays a fixed footer at the bottom of the page. -->
  <footer class="footer">Garcia Underground CAD © 2025</footer>

</body>
</html>