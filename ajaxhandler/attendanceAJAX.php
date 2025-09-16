<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";
require_once $path . "/attendanceapp/database/sessionDetails.php";
require_once $path . "/attendanceapp/database/facultyDetails.php";
require_once $path . "/attendanceapp/database/courseRegistrationDetails.php";
require_once $path . "/attendanceapp/database/attendanceDetails.php";

session_start();
if (!isset($_SESSION['attendance_list'])) {
    $_SESSION['attendance_list'] = []; // Initialize the list if not already done
}

function createCSVReport($list, $filename)
{
    $error = 0;
    $path = $_SERVER['DOCUMENT_ROOT'];
    $finalFileName = $path . $filename;
    try {
        $fp = fopen($finalFileName, "w");
        foreach ($list as $line) {
            fputcsv($fp, $line);
        }
        fclose($fp); // Ensure file is closed after writing
    } catch (Exception $e) {
        $error = 1;
    }
}

if (isset($_REQUEST['action'])) {
    $action = $_REQUEST['action'];

    // if ($action == "getSession") {
    //     $dbo = new Database();
    //     $sobj = new SessionDetails();
    //     $rv = $sobj->getSessions($dbo);
    //     echo json_encode($rv);
    // }



    if ($action == "getMonthlyAttendance") {
        $classid = $_POST['classid']; // Course ID
        $facid = $_POST['facid']; // Faculty ID
        $ondate = $_POST['ondate']; // Selected month-year (e.g., "2025-03")
    
        $dbo = new Database();
        $crgo = new CourseRegistrationDetails();
        $ado = new attendanceDetails();
    
        // Get all students registered for the course
        $allstudents = $crgo->getRegisteredStudents($dbo, $classid);
    
        // Get attendance records for the selected month and course
        $attendanceRecords = $ado->getAttendanceByCourseAndMonth($dbo, $classid, $facid, $ondate);
    
        // Group attendance records by date (YYYY-MM-DD)
        $attendanceByDate = [];
        foreach ($attendanceRecords as $record) {
            $onDate = date('Y-m-d', strtotime($record['on_date']));
            $day = date('d', strtotime($record['on_date']));
            $monthName = date('M', strtotime($record['on_date']));
    
            if (!isset($attendanceByDate[$onDate])) {
                $attendanceByDate[$onDate] = [
                    'formatted_date' => "$day $monthName",  // e.g., "24 Mar"
                    'attendance' => []
                ];
            }
    
            // Store attendance for each student by date
            $attendanceByDate[$onDate]['attendance'][] = [
                'student_id' => $record['student_id'],
                'status' => $record['status']
            ];
        }
    
        // Add attendance status for all students
        for ($i = 0; $i < count($allstudents); $i++) {
            $allstudents[$i]['attendance'] = [];
            foreach ($attendanceByDate as $date => $dateInfo) {
                $attendanceStatus = 'NO'; // Default to absent
                foreach ($dateInfo['attendance'] as $attendance) {
                    if ($allstudents[$i]['id'] == $attendance['student_id']) {
                        $attendanceStatus = $attendance['status'] == 'YES' ? 'YES' : 'NO';
                        break;
                    }
                }
                $allstudents[$i]['attendance'][$date] = $attendanceStatus;
            }
        }
    
        // Return the students with their attendance data
        echo json_encode([
            'students' => $allstudents,
            'attendance_by_date' => $attendanceByDate
        ]);
    }
    

    if ($action == "getFacultyCourses") {
        $facid = $_POST['facid'];
        // $sessionid = $_POST['sessionid'];
        $dbo = new Database();
        $fo = new faculty_details();
        $rv = $fo->getCoursesInASession($dbo, $facid);
        echo json_encode($rv);
    }

    if ($action == "getStudentList") {
        $classid = $_POST['classid'];
        // $sessionid = $_POST['sessionid'];
        $facid = $_POST['facid'];
        $ondate = $_POST['ondate'];
        $dbo = new Database();
        $crgo = new CourseRegistrationDetails();
        $allstudents = $crgo->getRegisteredStudents($dbo, $classid);
        $ado = new attendanceDetails();
        $presentStudents = $ado->getPresentListOfAClassByAFacOnADate($dbo, $classid, $facid, $ondate);

        for ($i = 0; $i < count($allstudents); $i++) {
            $allstudents[$i]['isPresent'] = 'NO';
            for ($j = 0; $j < count($presentStudents); $j++) {
                if ($allstudents[$i]['id'] == $presentStudents[$j]['student_id']) {
                    $allstudents[$i]['isPresent'] = 'YES';
                    break;
                }
            }
        }
        echo json_encode($allstudents);
    }

if ($action == "saveattendance") {
    $courseid = $_POST['courseid'];
    // $sessionid = $_POST['sessionid'];
    $studentid = $_POST['studentid'];
    $facultyid = $_POST['facultyid'];
    $ondate = $_POST['ondate'];
    $status = $_POST['ispresent'];

    // Store the attendance data in the session variable
    $attendanceRecord = [
        'courseid' => $courseid,
        // 'sessionid' => $sessionid,
        'studentid' => $studentid,
        'facultyid' => $facultyid,
        'ondate' => $ondate,
        'status' => $status,
    ];

    // Append the record to the session list
    $_SESSION['attendance_list'][] = $attendanceRecord;

    // Print the attendance record for debugging
    // echo "<pre>";
    // print_r($attendanceRecord);  // This will print out the attendance record
    // echo "</pre>";

    // You can process the attendance (save it to DB, etc.) here if needed.
    echo json_encode(["status" => "success", "message" => "Attendance record saved."]);
}

if ($action == "reportAttendance") {
    // Retrieve the stored attendance data
    $attendanceList = $_SESSION['attendance_list'];

    // Send the attendance data as JSON to the Python Flask app for updating Google Sheets
    $googleSheetUrl = "http://localhost:5000/update_attendance";  // Route for Google Sheets update
    $notifyParentsUrl = "http://localhost:5000/notifyParents";   // Route for notifying parents

    // Prepare the data
    $data = json_encode([
        // 'class_name' => 'Math101',  // Dynamically set this as needed
        'attendance' => $attendanceList
    ]);

    // Send data to the Python script for Google Sheets update
    $ch = curl_init($googleSheetUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    $responseGoogleSheet = curl_exec($ch);
    curl_close($ch);

    // Send data to the Python script for notifying parents
    $ch = curl_init($notifyParentsUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    $responseNotifyParents = curl_exec($ch);
    curl_close($ch);

    // Now save the attendance records to the database before clearing the session
    $dbo = new Database();
    $ado = new attendanceDetails();

    // Loop through the attendance list and save each record to the database
    foreach ($attendanceList as $attendanceRecord) {
        $courseid = $attendanceRecord['courseid'];
        $studentid = $attendanceRecord['studentid'];
        $facultyid = $attendanceRecord['facultyid'];
        $ondate = $attendanceRecord['ondate'];
        $status = $attendanceRecord['status'];

        // Save the attendance record to the database
        $ado->saveAttendance($dbo, $courseid, $facultyid, $studentid, $ondate, $status);
    }

    // Clear the session data after sending the attendance list to Python and saving it to the database
    $_SESSION['attendance_list'] = [];

    // Handle the response from Python
    echo json_encode([
        "status" => "success",
        "message" => "Attendance data sent to Python, updated in Google Sheets, and saved in the database."
    ]);
}


}
?>
