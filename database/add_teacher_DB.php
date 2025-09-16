<?php
session_start();

header("Content-Type: application/json");
ob_clean(); // Ensures no unexpected output before JSON response

$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";

$response = ["success" => false, "message" => "Something went wrong."];

if (
    !isset($_POST['teacherName'], $_POST['teacherUsername'], $_POST['teacherEmail'], $_POST['teacherPassword']) ||
    empty(trim($_POST['teacherName'])) ||
    empty(trim($_POST['teacherUsername'])) ||
    empty(trim($_POST['teacherEmail'])) ||
    empty(trim($_POST['teacherPassword']))
) {
    $response["message"] = "Missing required POST data.";
    echo json_encode($response);
    exit();
}

// Sanitize input
$name = trim($_POST['teacherName']);
$username = trim($_POST['teacherUsername']);
$email = trim($_POST['teacherEmail']);
$password = trim($_POST['teacherPassword']);
$userType = 'teacher';

try {
    $dbo = new Database();
    $conn = $dbo->conn;

    // Check if username already exists
    $checkStmt = $conn->prepare("SELECT id FROM faculty_details WHERE user_name = :username");
    $checkStmt->execute([":username" => $username]);

    if ($checkStmt->rowCount() > 0) {
        $response["message"] = "Username already exists.";
    } else {
        // Insert new teacher
        $insertStmt = $conn->prepare("
            INSERT INTO faculty_details (name, user_name, email, password, user_type)
            VALUES (:name, :username, :email, :password, :user_type)
        ");

        $insertStmt->execute([
            ":name" => $name,
            ":username" => $username,
            ":email" => $email,
            ":password" => $password,
            ":user_type" => $userType
        ]);

        $response["success"] = true;
        $response["message"] = "Teacher added successfully.";
    }
} catch (PDOException $e) {
    $response["message"] = "Database error: " . $e->getMessage();
}

echo json_encode($response);
?>
