<?php
session_start();
if (!isset($_SESSION["current_user"])) {
    header("Location: ../login.php");
    exit();
}

$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";
$dbo = new Database();

if (isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'getCurrentCourses':
            getCurrentCourses($dbo, $_POST['studentID']);
            break;
        case 'switchCourse':
            switchCourse($dbo, $_POST['studentID'], $_POST['currentCourseID'], $_POST['newCourseID']);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action.']);
    }
}

function getCurrentCourses($dbo, $studentID) {
    try {
        $query = "SELECT cd.id, cd.title 
                  FROM course_registration cr 
                  INNER JOIN course_details cd ON cr.course_id = cd.id 
                  WHERE cr.student_id = :studentID";
        $stmt = $dbo->conn->prepare($query);
        $stmt->bindParam(':studentID', $studentID);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($results) {
            echo json_encode(['success' => true, 'courses' => $results]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Student not registered in any course.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}

function switchCourse($dbo, $studentID, $currentCourseID, $newCourseID) {
    try {
        // Delete the current course registration
        $deleteQuery = "DELETE FROM course_registration 
                        WHERE student_id = :studentID AND course_id = :currentCourseID";
        $deleteStmt = $dbo->conn->prepare($deleteQuery);
        $deleteStmt->bindParam(':studentID', $studentID);
        $deleteStmt->bindParam(':currentCourseID', $currentCourseID);
        $deleteStmt->execute();

        if ($deleteStmt->rowCount() === 0) {
            echo json_encode(['success' => false, 'message' => 'Current course not found for student.']);
            return;
        }

        // Insert the new course registration
        $insertQuery = "INSERT INTO course_registration (student_id, course_id) VALUES (:studentID, :newCourseID)";
        $insertStmt = $dbo->conn->prepare($insertQuery);
        $insertStmt->bindParam(':studentID', $studentID);
        $insertStmt->bindParam(':newCourseID', $newCourseID);
        $insertStmt->execute();

        echo json_encode(['success' => true, 'message' => 'Course switched successfully.']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}
