<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";
require_once $path . "/attendanceapp/database/facultyDetails.php";
require_once $path . "/attendanceapp/database/attendanceFetchTable.php";

$action = $_POST['action'];

if ($action == "getFacultyCourses") {
    $facid = $_POST['facid'];
    $dbo = new Database();
    $fo = new faculty_details();
    $rv = $fo->getCoursesInASession($dbo, $facid);
    echo json_encode($rv);
} elseif ($action == "getAttendanceData") {
    $courseId = $_POST['courseId'];
    $selectedDate = $_POST['selectedDate'];

    $dbo = new Database();
    $data = getAttendanceDataForTable($dbo, $courseId, $selectedDate);
    echo json_encode($data);
}
?>