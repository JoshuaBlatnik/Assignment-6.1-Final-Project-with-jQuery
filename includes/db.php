<?php
// Defines a function that creates and returns a MySQL database connection for GU CAD.
function gucad_db()
{
  // Stores the database host name, which is localhost for XAMPP.
  $host = "localhost";

  // Stores the database username, which is root by default in XAMPP.
  $user = "root";

  // Stores the database password, which is blank by default in XAMPP.
  $pass = "";

  // Stores the database name that contains the GU CAD tables.
  $name = "gucad";

  // Creates a new MySQLi connection using the credentials above.
  $conn = new mysqli($host, $user, $pass, $name);

  // Checks whether the connection failed.
  if ($conn->connect_error) {
    // Sets the HTTP status code to 500 to indicate a server side error.
    http_response_code(500);

    // Sets the response type to JSON so the frontend can read it properly.
    header("Content-Type: application/json; charset=utf-8");

    // Sends a JSON error response including the connection error details.
    echo json_encode([
      "ok" => false,
      "error" => "Database connect error",
      "details" => $conn->connect_error
    ]);

    // Stops execution because the database connection is required to continue.
    exit;
  }

  // Attempts to set the database connection to use utf8mb4 for full Unicode support.
  if (!$conn->set_charset("utf8mb4")) {
    // Sets the HTTP status code to 500 to indicate a server side error.
    http_response_code(500);

    // Sets the response type to JSON so the frontend can read it properly.
    header("Content-Type: application/json; charset=utf-8");

    // Sends a JSON error response explaining that charset setup failed.
    echo json_encode([
      "ok" => false,
      "error" => "Charset failed"
    ]);

    // Stops execution because character encoding must be correct.
    exit;
  }

  // Returns the connected MySQLi object so other files can run queries.
  return $conn;
}