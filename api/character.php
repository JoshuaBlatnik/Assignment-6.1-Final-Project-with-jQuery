<?php
// Sets the response content type to JSON with UTF 8 encoding.
header("Content-Type: application/json; charset=utf-8");

// Loads the database connection helper file.
require_once __DIR__ . "/../includes/db.php";

// Creates a database connection using the helper function.
$conn = gucad_db();

// Defines a helper function that safely reads a POST value and trims whitespace.
function postv($k)
{
  // Returns the trimmed POST value if it exists, otherwise returns an empty string.
  return isset($_POST[$k]) ? trim((string)$_POST[$k]) : "";
}

// Reads the requested action from GET or POST data, and defaults to an empty string.
$action = isset($_REQUEST["action"]) ? trim((string)$_REQUEST["action"]) : "";

// Handles the read operations when no action is provided.
if ($action === "") {

  // Reads an optional id from the query string and converts it to an integer.
  $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

  // If an id is provided, return one character record.
  if ($id > 0) {

    // Prepares a parameterized query to safely select one character by id.
    $stmt = $conn->prepare(
      "SELECT
        id, first, last, mi, dob, sex, aka, residence, zip, occupation, height, weight,
        skin_tone, hair_color, eye_color, em_contact, em_relationship, em_phone
      FROM characters
      WHERE id = ?"
    );

    // Returns an error if the SQL statement could not be prepared.
    if (!$stmt) {
      // Sets a server error status code because statement preparation failed.
      http_response_code(500);
      // Sends a JSON error response.
      echo json_encode(["ok" => false, "error" => "Prepare failed"]);
      // Stops execution because the request cannot continue.
      exit;
    }

    // Binds the id parameter as an integer to the prepared statement.
    $stmt->bind_param("i", $id);
    // Executes the prepared statement against the database.
    $stmt->execute();
    // Retrieves the result set produced by the statement.
    $res = $stmt->get_result();
    // Fetches the first row as an associative array, or null if no row exists.
    $row = $res ? $res->fetch_assoc() : null;

    // Returns a not found error if no matching character exists.
    if (!$row) {
      // Sets a 404 status code because no record matched the id.
      http_response_code(404);
      // Sends a JSON error response stating the record was not found.
      echo json_encode(["ok" => false, "error" => "Not found"]);
      // Stops execution because there is no record to return.
      exit;
    }

    // Sends the matching character record as JSON.
    echo json_encode(["ok" => true, "character" => $row]);
    // Stops execution after sending the response.
    exit;
  }

  // Runs a query that returns a lightweight list used for the saved characters menu.
  $res = $conn->query("SELECT id, first, last, dob FROM characters ORDER BY id DESC");

  // Returns an error if the query failed.
  if (!$res) {
    // Sets a server error status code because the query failed.
    http_response_code(500);
    // Sends a JSON error response.
    echo json_encode(["ok" => false, "error" => "Query failed"]);
    // Stops execution because there is no result set to return.
    exit;
  }

  // Creates an array that will hold all character rows.
  $out = [];

  // Loops through each database row and adds it to the output array.
  while ($row = $res->fetch_assoc()) {
    // Appends the current row to the output list.
    $out[] = $row;
  }

  // Sends the list of characters as JSON.
  echo json_encode(["ok" => true, "characters" => $out]);
  // Stops execution after sending the response.
  exit;
}

// Handles create requests when the action is create.
if ($action === "create") {

  // Reads the first name from POST data.
  $first = postv("first");
  // Reads the last name from POST data.
  $last = postv("last");

  // Validates required fields before inserting.
  if ($first === "" || $last === "") {
    // Sets a bad request status code because required data is missing.
    http_response_code(400);
    // Sends a JSON error message for the client to display.
    echo json_encode(["ok" => false, "error" => "First and last are required"]);
    // Stops execution because the insert cannot proceed.
    exit;
  }

  // Reads all other fields from POST data.
  $mi = postv("mi");
  $dob = postv("dob");
  $sex = postv("sex");
  $aka = postv("aka");
  $residence = postv("residence");
  $zip = postv("zip");
  $occupation = postv("occupation");
  $height = postv("height");
  $weight = postv("weight");
  $skin_tone = postv("skin_tone");
  $hair_color = postv("hair_color");
  $eye_color = postv("eye_color");
  $em_contact = postv("em_contact");
  $em_relationship = postv("em_relationship");
  $em_phone = postv("em_phone");

  // Prepares the DOB value as null when the user did not provide a date.
  $dob_db = null;

  // Sets the DOB value when a date is provided.
  if ($dob !== "") $dob_db = $dob;

  // Prepares a parameterized insert query to safely insert a new row.
  $stmt = $conn->prepare(
    "INSERT INTO characters
    (first,last,mi,dob,sex,aka,residence,zip,occupation,height,weight,skin_tone,hair_color,eye_color,em_contact,em_relationship,em_phone)
    VALUES
    (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"
  );

  // Returns an error if the insert statement could not be prepared.
  if (!$stmt) {
    // Sets a server error status code because statement preparation failed.
    http_response_code(500);
    // Sends a JSON error response.
    echo json_encode(["ok" => false, "error" => "Prepare failed"]);
    // Stops execution because the insert cannot continue.
    exit;
  }

  // Binds the input values to the insert statement in the correct order.
  $stmt->bind_param(
    "sssssssssssssssss",
    $first,
    $last,
    $mi,
    $dob_db,
    $sex,
    $aka,
    $residence,
    $zip,
    $occupation,
    $height,
    $weight,
    $skin_tone,
    $hair_color,
    $eye_color,
    $em_contact,
    $em_relationship,
    $em_phone
  );

  // Executes the insert statement and checks for failure.
  if (!$stmt->execute()) {
    // Sets a server error status code because the insert failed.
    http_response_code(500);
    // Sends a JSON error response.
    echo json_encode(["ok" => false, "error" => "Insert failed"]);
    // Stops execution because the insert did not succeed.
    exit;
  }

  // Sends a success response that includes the new record id.
  echo json_encode(["ok" => true, "id" => $stmt->insert_id]);
  // Stops execution after sending the response.
  exit;
}

// Handles update requests when the action is update.
if ($action === "update") {

  // Reads the id to update from POST data and converts it to an integer.
  $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

  // Validates that the id is valid before attempting an update.
  if ($id <= 0) {
    // Sets a bad request status code because the id is invalid.
    http_response_code(400);
    // Sends a JSON error response.
    echo json_encode(["ok" => false, "error" => "Invalid id"]);
    // Stops execution because there is no valid record to update.
    exit;
  }

  // Reads the first name from POST data.
  $first = postv("first");
  // Reads the last name from POST data.
  $last = postv("last");

  // Validates required fields before updating.
  if ($first === "" || $last === "") {
    // Sets a bad request status code because required data is missing.
    http_response_code(400);
    // Sends a JSON error response.
    echo json_encode(["ok" => false, "error" => "First and last are required"]);
    // Stops execution because the update cannot proceed.
    exit;
  }

  // Reads all other fields from POST data.
  $mi = postv("mi");
  $dob = postv("dob");
  $sex = postv("sex");
  $aka = postv("aka");
  $residence = postv("residence");
  $zip = postv("zip");
  $occupation = postv("occupation");
  $height = postv("height");
  $weight = postv("weight");
  $skin_tone = postv("skin_tone");
  $hair_color = postv("hair_color");
  $eye_color = postv("eye_color");
  $em_contact = postv("em_contact");
  $em_relationship = postv("em_relationship");
  $em_phone = postv("em_phone");

  // Prepares the DOB value as null when the user did not provide a date.
  $dob_db = null;

  // Sets the DOB value when a date is provided.
  if ($dob !== "") $dob_db = $dob;

  // Prepares a parameterized update query to safely update a row.
  $stmt = $conn->prepare(
    "UPDATE characters SET
      first = ?,
      last = ?,
      mi = ?,
      dob = ?,
      sex = ?,
      aka = ?,
      residence = ?,
      zip = ?,
      occupation = ?,
      height = ?,
      weight = ?,
      skin_tone = ?,
      hair_color = ?,
      eye_color = ?,
      em_contact = ?,
      em_relationship = ?,
      em_phone = ?
    WHERE id = ?"
  );

  // Returns an error if the update statement could not be prepared.
  if (!$stmt) {
    // Sets a server error status code because statement preparation failed.
    http_response_code(500);
    // Sends a JSON error response.
    echo json_encode(["ok" => false, "error" => "Prepare failed"]);
    // Stops execution because the update cannot continue.
    exit;
  }

  // Binds the input values and id to the update statement in the correct order.
  $stmt->bind_param(
    "sssssssssssssssssi",
    $first,
    $last,
    $mi,
    $dob_db,
    $sex,
    $aka,
    $residence,
    $zip,
    $occupation,
    $height,
    $weight,
    $skin_tone,
    $hair_color,
    $eye_color,
    $em_contact,
    $em_relationship,
    $em_phone,
    $id
  );

  // Executes the update statement and checks for failure.
  if (!$stmt->execute()) {
    // Sets a server error status code because the update failed.
    http_response_code(500);
    // Sends a JSON error response.
    echo json_encode(["ok" => false, "error" => "Update failed"]);
    // Stops execution because the update did not succeed.
    exit;
  }

  // Sends a success response after the update completes.
  echo json_encode(["ok" => true]);
  // Stops execution after sending the response.
  exit;
}

// Handles delete requests when the action is delete.
if ($action === "delete") {

  // Reads the id to delete from POST data and converts it to an integer.
  $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

  // Validates that the id is valid before attempting a delete.
  if ($id <= 0) {
    // Sets a bad request status code because the id is invalid.
    http_response_code(400);
    // Sends a JSON error response.
    echo json_encode(["ok" => false, "error" => "Invalid id"]);
    // Stops execution because there is no valid record to delete.
    exit;
  }

  // Prepares a parameterized delete query to safely delete a row.
  $stmt = $conn->prepare("DELETE FROM characters WHERE id = ?");

  // Returns an error if the delete statement could not be prepared.
  if (!$stmt) {
    // Sets a server error status code because statement preparation failed.
    http_response_code(500);
    // Sends a JSON error response.
    echo json_encode(["ok" => false, "error" => "Prepare failed"]);
    // Stops execution because the delete cannot continue.
    exit;
  }

  // Binds the id parameter to the delete statement as an integer.
  $stmt->bind_param("i", $id);

  // Executes the delete statement and checks for failure.
  if (!$stmt->execute()) {
    // Sets a server error status code because the delete failed.
    http_response_code(500);
    // Sends a JSON error response.
    echo json_encode(["ok" => false, "error" => "Delete failed"]);
    // Stops execution because the delete did not succeed.
    exit;
  }

  // Sends a success response after the delete completes.
  echo json_encode(["ok" => true]);
  // Stops execution after sending the response.
  exit;
}

// Sets a bad request status code because the action was not recognized.
http_response_code(400);

// Sends a JSON error response for unknown actions.
echo json_encode(["ok" => false, "error" => "Unknown action"]);