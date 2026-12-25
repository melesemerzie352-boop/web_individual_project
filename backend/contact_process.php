
<?php

// Set the response format to JSON
header("Content-Type: application/json");

// Connect to the database
require_once "../config/database.php";

// Check whether the request method is POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);

    exit();
}

// Receive data from the contact form
$name = trim($_POST["name"] ?? "");
$fatherName = trim($_POST["fatherName"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");

// Validate the submitted information
if (
    $name === "" ||
    $fatherName === "" ||
    $email === "" ||
    $message === ""
) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "All fields are required."
    ]);

    exit();
}

// Validate names
if (
    !preg_match("/^[a-zA-Z ]+$/", $name) ||
    !preg_match("/^[a-zA-Z ]+$/", $fatherName)
) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Names must contain letters only."
    ]);

    exit();
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);

    exit();
}

// Validate message length
if (strlen($message) < 10) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Message must contain at least 10 characters."
    ]);

    exit();
}

// Insert the message into the database
try {

    $sql = "INSERT INTO contact_messages
            (name, father_name, email, message)
            VALUES (:name, :father_name, :email, :message)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":name" => $name,
        ":father_name" => $fatherName,
        ":email" => $email,
        ":message" => $message
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Your message was successfully delivered!"
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to save your message. Please try again."
    ]);

}

?>
