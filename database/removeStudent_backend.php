<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";
require_once $path . "/attendanceapp/database/facultyDetails.php";

$response = array();

if (!isset($_SESSION['current_user'])) {
    $response['success'] = false;
    $response['message'] = "Session expired. Please login again.";
    echo json_encode($response);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';
$studentId = $data['studentId'] ?? '';

try {
    $dbo = new Database();

    if ($action === 'search') {
        $query = "SELECT name FROM student_details WHERE id = :studentId";
        $stmt = $dbo->conn->prepare($query);
        $stmt->bindParam(":studentId", $studentId);
        $stmt->execute();

        if ($stmt->rowCount() === 0) {
            $response['success'] = false;
            $response['message'] = "Student not found.";
        } else {
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            $response['name'] = $student['name'];

            $courseQuery = "
                SELECT cr.course_id, cd.title AS course_name
                FROM course_registration cr
                JOIN course_details cd ON cr.course_id = cd.id
                WHERE cr.student_id = :studentId
            ";
            $stmt2 = $dbo->conn->prepare($courseQuery);
            $stmt2->bindParam(":studentId", $studentId);
            $stmt2->execute();
            $courses = $stmt2->fetchAll(PDO::FETCH_ASSOC);

            $response['success'] = true;
            $response['courses'] = $courses;
        }
    } elseif ($action === 'remove') {
        $option = $data['option'] ?? '';

        if ($option === 'class') {
            $courseId = $data['courseId'] ?? '';
            $deleteQuery = "DELETE FROM course_registration WHERE student_id = :studentId AND course_id = :courseId";
            $stmt = $dbo->conn->prepare($deleteQuery);
            $stmt->bindParam(":studentId", $studentId);
            $stmt->bindParam(":courseId", $courseId);
        } elseif ($option === 'school') {
            $deleteQuery = "DELETE FROM course_registration WHERE student_id = :studentId";
            $stmt = $dbo->conn->prepare($deleteQuery);
            $stmt->bindParam(":studentId", $studentId);
        } else {
            throw new Exception("Invalid removal option.");
        }

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Student removal successful.";
        } else {
            $response['success'] = false;
            $response['message'] = "Error executing removal.";
        }
    } else {
        $response['success'] = false;
        $response['message'] = "Invalid action.";
    }
} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = "Exception: " . $e->getMessage();
}

echo json_encode($response);
?>