<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION["current_user"])) {
    header("Location: ../login.php");
    exit();
}

$facid = $_SESSION["current_user"];

$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";

$dbo = new Database();

if (isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'getCurrentCourse':
            if (isset($_POST['studentID'], $_POST['facid'])) {
                getCurrentCourse($dbo, $_POST['studentID'], $_POST['facid']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Missing parameters.']);
            }
            break;

        case 'switchCourse':
            if (isset($_POST['studentID'], $_POST['currentCourseID'], $_POST['newCourseID'])) {
                switchCourse($dbo, $_POST['studentID'], $_POST['currentCourseID'], $_POST['newCourseID']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Missing parameters.']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action.']);
    }
}

function getCurrentCourse($dbo, $studentID, $facid) {
    try {
        // Get all courses that student is registered in AND that belong to this faculty
        $query = "SELECT cd.id AS courseID, cd.title AS courseTitle 
                  FROM course_registration cr
                  INNER JOIN course_details cd ON cr.course_id = cd.id
                  INNER JOIN course_allotment ca ON cd.id = ca.course_id
                  WHERE cr.student_id = :studentID AND ca.faculty_id = :facid";
        $stmt = $dbo->conn->prepare($query);
        $stmt->bindParam(':studentID', $studentID);
        $stmt->bindParam(':facid', $facid);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($results && count($results) > 0) {
            echo json_encode(['success' => true, 'courses' => $results]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Student is not registered in any of your courses.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}

function switchCourse($dbo, $studentID, $currentCourseID, $newCourseID) {
    try {
        // Update only the specific course registration of that student
        $query = "UPDATE course_registration 
                  SET course_id = :newCourseID 
                  WHERE student_id = :studentID AND course_id = :currentCourseID";
        $stmt = $dbo->conn->prepare($query);
        $stmt->bindParam(':newCourseID', $newCourseID);
        $stmt->bindParam(':studentID', $studentID);
        $stmt->bindParam(':currentCourseID', $currentCourseID);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Course switched successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Switch failed or no changes detected.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}
?>
