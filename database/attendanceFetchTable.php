<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";
require_once $path . "/attendanceapp/database/courseRegistration.php";
require_once $path . "/attendanceapp/database/studentDetails.php";
require_once $path . "/attendanceapp/database/attendanceDetails.php";

function getAttendanceDataForTable($dbo, $courseId, $selectedMonthYear) {
    $cro = new course_registration();
    $sdo = new student_details();
    $ado = new attendance_details();

    // 1. Fetch registered students for the course
    $registeredStudents = $cro->getStudentsByCourse($dbo, $courseId);
    $students = [];
    foreach ($registeredStudents as $student) {
        $studentDetails = $sdo->getStudentById($dbo, $student['student_id']);
        if ($studentDetails) {
            $students[] = [
                'student_id' => $student['student_id'],
                'student_name' => $studentDetails['student_name']
            ];
        }
    }

    // 2. Fetch attendance records for the selected month and year
    $attendanceRecords = $ado->getAttendanceByCourseMonth($dbo, $courseId, $selectedMonthYear);

    return ['students' => $students, 'attendanceRecords' => $attendanceRecords];
}

function getAttendanceByCourseMonth($dbo, $courseId, $selectedMonthYear) {
    $ado = new attendance_details();
    return $ado->getAttendanceByCourseMonth($dbo, $courseId, $selectedMonthYear);
}
?>