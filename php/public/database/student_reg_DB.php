<?php
// Start the session and ensure the user is authenticated
session_start();

// Ensure proper error reporting is enabled for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Define the base path (document root) to reference the correct file paths
$path = $_SERVER['DOCUMENT_ROOT'];

// Include the database connection and any necessary files
require_once $path . "/attendanceapp/database/database.php";  
require_once $path . "/attendanceapp/database/facultyDetails.php";

// Capture POST data
$studentID = $_POST['studentID'];
$studentName = $_POST['studentName'];
$courseTitle = $_POST['course']; // Course title, not ID

// Prepare a response array
$response = array();

// Function to get course ID by course title
function getCourseIDByTitle($courseTitle) {
    try {
        $dbo = new Database();
        $query = "SELECT id FROM course_details WHERE title = :courseTitle LIMIT 1";
        $stmt = $dbo->conn->prepare($query);
        $stmt->bindParam(':courseTitle', $courseTitle);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['id'];
        } else {
            return null;
        }
    } catch (Exception $e) {
        return null;
    }
}

try {
    $dbo = new Database();  // Database connection

    // Get course ID by title - if not found, abort
    $courseID = getCourseIDByTitle($courseTitle);
    if ($courseID === null) {
        $response['success'] = false;
        $response['message'] = 'Course not found.';
        echo json_encode($response);
        exit();
    }
    
    // Check if the student exists in the student_details table
    $studentQuery = "SELECT * FROM student_details WHERE id = :studentID";
    $stmtStudent = $dbo->conn->prepare($studentQuery);
    $stmtStudent->bindParam(':studentID', $studentID);
    $stmtStudent->execute();
    
    // If student does not exist, insert the student data
    if ($stmtStudent->rowCount() == 0) {
        $insertStudentQuery = "INSERT INTO student_details (id, name) VALUES (:studentID, :studentName)";
        $stmtInsertStudent = $dbo->conn->prepare($insertStudentQuery);
        $stmtInsertStudent->bindParam(':studentID', $studentID);
        $stmtInsertStudent->bindParam(':studentName', $studentName);
        if (!$stmtInsertStudent->execute()) {
            $response['success'] = false;
            $response['message'] = 'Error inserting student: ' . implode(":", $stmtInsertStudent->errorInfo());
            echo json_encode($response);
            exit();
        }
    }
    
    // Now check if the student is already registered for the selected course
    $regCheckQuery = "SELECT * FROM course_registration WHERE student_id = :studentID AND course_id = :courseID";
    $stmtRegistration = $dbo->conn->prepare($regCheckQuery);
    $stmtRegistration->bindParam(':studentID', $studentID);
    $stmtRegistration->bindParam(':courseID', $courseID);
    $stmtRegistration->execute();
    
    if ($stmtRegistration->rowCount() > 0) {
        $response['success'] = false;
        $response['message'] = 'Student already registered for that course.';
        echo json_encode($response);
        exit();
    }
    
    // Register the student for the course since they are not yet registered for it
    $insertCourseQuery = "INSERT INTO course_registration (student_id, course_id) VALUES (:studentID, :courseID)";
    $stmtInsertCourse = $dbo->conn->prepare($insertCourseQuery);
    $stmtInsertCourse->bindParam(':studentID', $studentID);
    $stmtInsertCourse->bindParam(':courseID', $courseID);
    
    if (!$stmtInsertCourse->execute()) {
        $response['success'] = false;
        $response['message'] = 'Error registering student for course: ' . implode(":", $stmtInsertCourse->errorInfo());
        echo json_encode($response);
        exit();
    }
    
    // Return success response if registration completed
    $response['success'] = true;
    $response['message'] = 'Student successfully registered for the course!';
    
} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = 'Error: ' . $e->getMessage();
}

// Return the response as JSON
echo json_encode($response);
?>
