<?php
session_start();

if (!isset($_SESSION["current_user"])) {
    header("Location: login.php");
    exit();
}

$facid = $_SESSION["current_user"];

$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";
require_once $path . "/attendanceapp/database/facultyDetails.php";

$dbo = new Database();
$fdo = new faculty_details();

// Get faculty name (optional display)
$facultyName = $fdo->getFacultyNameById($dbo, $facid);

// Get courses assigned to this faculty
$courses = $fdo->getCoursesInASession($dbo, $facid);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Switch Class</title>
    <link rel="stylesheet" href="css/switchClass.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Staatliches&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Dangrek&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="logo"><img src="images/test_logo.png" alt="School Logo" /></div>
        <div class="brand-name">សាលាពិភពភាសាអន្តរជាតិ</div>
    </header>

    <main>
        <div class="form-container">
            <h2 id="switchClassTitle">Switch Class</h2>

            <form id="switchClassForm">
                <div class="input-group">
                    <label for="studentID">Student ID:</label>
                    <div style="display: flex; align-items: center;">
                        <input type="text" id="studentID" name="studentID" required />
                        <button type="button" id="findStudent" style="margin-left: 10px; padding: 5px 10px;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <div class="input-group">
                    <label for="currentCourse">Current Course:</label>
                    <select id="currentCourse" name="currentCourse" disabled>
                        <option value="">Select Student ID First</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="newCourse">New Course:</label>
                    <select id="newCourse" name="newCourse" required>
                        <option value="">Select a new course</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?= htmlspecialchars($course['id']); ?>"><?= htmlspecialchars($course['title']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group">
                    <button type="submit" class="switch-btn">Switch Course</button>
                </div>
            </form>
        </div>

        <!-- Toast container -->
        <div id="toast" 
            style="position: fixed; bottom: 20px; right: 20px; 
                    background: #333; color: #fff; padding: 12px 20px; 
                    border-radius: 8px; display: none;">
        </div>
    </main>

    <footer>
        <div class="faculty-info">
            <p id="facultyName">Copyright © WOLS2025</p>
        </div>
    </footer>

    <script src="js/jquery.js"></script>
    <script>
        function showToast(message, type="success") {
            let toast = $("#toast");
            toast.text(message);
            toast.css("background", type === "success" ? "#28a745" : "#dc3545");
            toast.fadeIn(400).delay(2000).fadeOut(400);
        }

        $(function () {
            $('#findStudent').on('click', function () {
                const studentID = $('#studentID').val().trim();
                if (!studentID) {
                    // alert('Please enter a student ID.');
                    showToast("Please enter a student ID", "error")
                    return;
                }

                $.ajax({
                    url: 'database/switchClass_DB.php',
                    type: 'POST',
                    data: { action: 'getCurrentCourse', studentID: studentID, facid: <?= json_encode($facid); ?> },
                    success: function (response) {
                        try {
                            const res = JSON.parse(response);
                            if (res.success) {
                                $('#currentCourse').prop('disabled', false).empty();

                                // Add all current courses as options
                                res.courses.forEach(function(course) {
                                    $('#currentCourse').append(`<option value="${course.courseID}">${course.courseTitle}</option>`);
                                });

                                // Reset newCourse dropdown excluding all current courses
                                $('#newCourse').empty().append('<option value="">Select a new course</option>');

                                const currentCourseIDs = res.courses.map(c => c.courseID);

                                <?php foreach ($courses as $course): ?>
                                    if (!currentCourseIDs.includes(<?= json_encode($course['id']); ?>)) {
                                        $('#newCourse').append(
                                            `<option value="<?= htmlspecialchars($course['id']); ?>"><?= htmlspecialchars($course['title']); ?></option>`
                                        );
                                    }
                                <?php endforeach; ?>
                            } else {
                                // alert(res.message);
                                showToast(res.message, "error")
                                $('#currentCourse').prop('disabled', true).empty()
                                    .append('<option value="">Select Student ID First</option>');
                                $('#newCourse').empty().append('<option value="">Select a new course</option>');
                            }
                        } catch (e) {
                            console.error('Response parse error:', e);
                            // alert('An error occurred while processing the response.');
                            showToast("An error occured!", "error")
                        }
                    },
                    error: function () {
                        // alert('An error occurred while fetching course data.');
                        showToast("Course fetching error!", "error")
                    }
                });
            });

            $('#switchClassForm').on('submit', function (e) {
                e.preventDefault();

                const studentID = $('#studentID').val().trim();
                const currentCourseID = $('#currentCourse').val();
                const newCourseID = $('#newCourse').val();

                if (!studentID || !currentCourseID || !newCourseID) {
                    // alert('Please fill out all fields.');
                    showToast("Please fill out all fields.")
                    return;
                }

                $.ajax({
                    url: 'database/switchClass_DB.php',
                    type: 'POST',
                    data: { action: 'switchCourse', studentID: studentID, currentCourseID: currentCourseID, newCourseID: newCourseID },
                    success: function (response) {
                        try {
                            const res = JSON.parse(response);
                            if (res.success) {
                                // alert('Course switched successfully!');
                                showToast("Course switch successfully!", "success")
                                $('#switchClassForm')[0].reset();
                                $('#currentCourse').prop('disabled', true).empty()
                                    .append('<option value="">Select Student ID First</option>');
                                $('#newCourse').empty().append('<option value="">Select a new course</option>');
                            } else {
                                // alert(res.message);
                                showToast(res.message, "error")
                            }
                        } catch (e) {
                            // console.error('Response parse error:', e);
                            // alert('An error occurred while processing the response.');
                            showToast("Response error!", "error")
                        }
                    },
                    error: function () {
                        // alert('An error occurred while switching courses.');
                        showToast("Course Swiching Error!", "error")
                    }
                });
            });
        });
    </script>
</body>
</html>
