<?php
// Start session and verify that the user is logged in
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Define document root to include external files correctly
$path = $_SERVER['DOCUMENT_ROOT'];

// Include the database connection and faculty details
require_once $path . "/attendanceapp/database/database.php";
require_once $path . "/attendanceapp/database/facultyDetails.php";

// Prepare a response array
$response = array();

// Ensure that the user is logged in
if (!isset($_SESSION["current_user"])) {
    $response['success'] = false;
    $response['message'] = "Session expired. Please login again.";
    echo json_encode($response);
    exit();
}

$facid = $_SESSION["current_user"];
$courseName = $_POST['courseName'];
$shortcutName = $_POST['shortcutName'];

try {
    $dbo = new Database();

    // First, check if the course already exists in the course_details table
    $query = "SELECT * FROM course_details WHERE title = :courseName AND code = :shortcutName";
    $stmt = $dbo->conn->prepare($query);
    $stmt->bindParam(':courseName', $courseName);
    $stmt->bindParam(':shortcutName', $shortcutName);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Course already exists – return an error message
        $response['success'] = false;
        $response['message'] = 'Course already exists.';
        echo json_encode($response);
        exit();
    } else {
        // Insert the new course into course_details (columns: title, code)
        $insertQuery = "INSERT INTO course_details (title, code) VALUES (:courseName, :shortcutName)";
        $stmt = $dbo->conn->prepare($insertQuery);
        $stmt->bindParam(':courseName', $courseName);
        $stmt->bindParam(':shortcutName', $shortcutName);
        if (!$stmt->execute()){
            $response['success'] = false;
            $errorInfo = implode(":", $stmt->errorInfo());
            $response['message'] = "Error inserting course record: " . $errorInfo;
            echo json_encode($response);
            exit();
        }

        // Retrieve the ID of the course we just inserted by matching title and code
        $query2 = "SELECT id FROM course_details WHERE title = :courseName AND code = :shortcutName LIMIT 1";
        $stmt2 = $dbo->conn->prepare($query2);
        $stmt2->bindParam(':courseName', $courseName);
        $stmt2->bindParam(':shortcutName', $shortcutName);
        $stmt2->execute();
        if ($stmt2->rowCount() > 0) {
            $result = $stmt2->fetch(PDO::FETCH_ASSOC);
            $courseID = $result['id'];

            // Assign the newly created course to the current faculty by inserting into course_allotment
            $insertAllotmentQuery = "INSERT INTO course_allotment (course_id, faculty_id) VALUES (:courseID, :facultyID)";
            $stmt3 = $dbo->conn->prepare($insertAllotmentQuery);
            $stmt3->bindParam(':courseID', $courseID);
            $stmt3->bindParam(':facultyID', $facid);
            if (!$stmt3->execute()){
                $response['success'] = false;
                $errorInfo = implode(":", $stmt3->errorInfo());
                $response['message'] = "Error assigning course to faculty: " . $errorInfo;
                echo json_encode($response);
                exit();
            }
            $response['success'] = true;
            $response['message'] = "Course registered and assigned successfully!";
        } else {
            $response['success'] = false;
            $response['message'] = "Inserted course could not be found.";
        }
    }
} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = "Error: " . $e->getMessage();
}

// Return the response as JSON
echo json_encode($response);
?>
