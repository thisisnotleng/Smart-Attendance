<?php
session_start();

// If session does not exist, redirect to login page
if (!isset($_SESSION["current_user"])) {
    header("Location: login.php");
    exit();
}

// Retrieve faculty ID
$facid = $_SESSION["current_user"];

// Include database and faculty details files
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";
require_once $path . "/attendanceapp/database/facultyDetails.php";

// Create an instance of the faculty details class
$dbo = new Database();
$fdo = new faculty_details();

// Retrieve faculty name by ID
$facultyName = $fdo->getFacultyNameById($dbo, $facid);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Report Table</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
</head>
<body>
    <h1>Attendance Report Table for <?= $facultyName ?></h1>

    <div class="classlist-area" id="classlistarea">
        </div>

    <div>
        <label for="monthYearPicker">Select Month and Year:</label>
        <input type="text" id="monthYearPicker" readonly>
    </div>

    <div id="attendanceTableContainer">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    </tr>
            </thead>
            <tbody>
                </tbody>
        </table>
    </div>

    <script>
        $(function() {
            $("#monthYearPicker").datepicker({
                changeMonth: true,
                changeYear: true,
                dateFormat: 'yy-mm',
                showButtonPanel: true,
                onClose: function(dateText, inst) {
                    $(this).datepicker('setDate', new Date(inst.selectedYear, inst.selectedMonth, 1));
                    loadAttendanceData(<?= $facid ?>);
                }
            });
            fetchFacultyCourses(<?= $facid ?>);
        });

        function fetchFacultyCourses(facid) {
            $.ajax({
                url: "attendanceapp/ajaxhandler/report_table_ajax.php",
                type: "POST",
                dataType: "json",
                data: { facid: facid, action: "getFacultyCourses" },
                success: function(rv) {
                    let x = getCourseCardHTML(rv);
                    $("#classlistarea").html(x);
                    $('.course-card').click(function() {
                        const courseId = $(this).data('id');
                        $('#classlistarea .course-card').removeClass('selected');
                        $(this).addClass('selected');
                        loadAttendanceData(<?= $facid ?>, courseId);
                    });
                },
                error: function(e) {
                    alert("Error fetching courses!");
                }
            });
        }

        function getCourseCardHTML(courses) {
            let html = '';
            courses.forEach(course => {
                html += `<div class="course-card" data-courseid="${course.course_id}">${course.course_name}</div>`;
            });
            return html;
        }

        function loadAttendanceData(facid, courseId = null) {
            const selectedDate = $('#monthYearPicker').val();
            if (!selectedDate || !courseId) return;

            $.ajax({
                url: "ajaxhandler/report_table_ajax.php",
                type: "POST",
                dataType: "json",
                data: {
                    facid: facid,
                    courseId: courseId,
                    selectedDate: selectedDate,
                    action: "getAttendanceData"
                },
                success: function(data) {
                    populateAttendanceTable(data);
                },
                error: function(e) {
                    alert("Error fetching attendance data!");
                }
            });
        }

        function populateAttendanceTable(data) {
            const tableBody = $('#attendanceTableContainer tbody');
            const tableHead = $('#attendanceTableContainer thead tr');
            tableBody.empty();
            tableHead.find('th:gt(2)').remove();

            if (data.attendanceRecords && data.attendanceRecords.length > 0) {
                const dates = [...new Set(data.attendanceRecords.map(record => record.on_date))];
                dates.sort();

                dates.forEach(date => {
                    const dateObj = new Date(date);
                    const formattedDate = dateObj.getDate() + ' ' + dateObj.toLocaleString('default', { month: 'short' });
                    tableHead.append(`<th>${formattedDate}</th>`);
                });

                let studentIndex = 1;
                data.students.forEach(student => {
                    let rowHTML = `<tr><td>${studentIndex++}</td><td>${student.student_id}</td><td>${student.student_name}</td>`;
                    dates.forEach(date => {
                        const attendance = data.attendanceRecords.find(record => record.student_id === student.student_id && record.on_date === date);
                        rowHTML += `<td>${attendance && attendance.status === 'YES' ? '&#10004;' : ''}</td>`;
                    });
                    rowHTML += '</tr>';
                    tableBody.append(rowHTML);
                });
            } else if (data.students && data.students.length > 0) {
                let studentIndex = 1;
                data.students.forEach(student => {
                    tableBody.append(`<tr><td>${studentIndex++}</td><td>${student.student_id}</td><td>${student.student_name}</td></tr>`);
                });
            } else {
                tableBody.append('<tr><td colspan="3">No attendance records or students found.</td></tr>');
            }
        }
    </script>
</body>
</html>