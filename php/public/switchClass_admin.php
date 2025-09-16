<?php
session_start();
if (!isset($_SESSION["current_user"])) {
    header("Location: login.php");
    exit();
}

$adminID = $_SESSION["current_user"];

$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";
require_once $path . "/attendanceapp/database/facultyDetails.php";

$dbo = new Database();
$fdo = new faculty_details();

// Admin can access all courses
$courses = $dbo->conn->query("SELECT id, title FROM course_details")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Switch Class</title>
    <link rel="stylesheet" href="css/switchClass_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Staatliches&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="logo"><img src="images/test_logo.png" alt="School Logo"></div>
        <div class="brand-name">សាលាពិភពភាសាអន្តរជាតិ</div>
    </header>

    <main>
        <div class="form-container">
            <h2>Admin - Switch Class</h2>

            <form id="adminSwitchClassForm">
                <div class="input-group">
                    <label for="studentID">Student ID:</label>
                    <div style="display: flex; align-items: center; gap: 10px">
                        <input type="text" id="studentID" name="studentID" required>
                        <button type="button" id="findStudent"><i class="fas fa-search"></i></button>
                    </div>
                </div>

                <div class="input-group">
                    <label for="currentCourse">Current Course:</label>
                    <select id="currentCourse" name="currentCourse" required>
                        <option value="">Select Student ID First</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="newCourse">New Course:</label>
                    <select id="newCourse" name="newCourse" required>
                        <option value="">Select a new course</option>
                        <?php foreach ($courses as $course) { ?>
                            <option value="<?php echo $course['id']; ?>"><?php echo $course['title']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="input-group">
                    <button type="submit" class="switch-btn">Switch Course</button>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <div class="faculty-info">
            <p>© WOLS2025</p>
        </div>
    </footer>

    <script src="js/jquery.js"></script>
    <script>
        $(document).ready(function () {
            $('#findStudent').click(function () {
                let studentID = $('#studentID').val();
                if (!studentID) return alert('Please enter a student ID.');

                $.post('database/switchClass_admin_DB.php', {
                    action: 'getCurrentCourses',
                    studentID: studentID
                }, function (response) {
                    try {
                        let res = JSON.parse(response);
                        if (res.success) {
                            let options = res.courses.map(course => 
                                `<option value="${course.id}">${course.title}</option>`
                            ).join('');
                            $('#currentCourse').html(options || '<option value="">No current courses</option>');
                            $('#newCourse').val('');
                        } else {
                            alert(res.message);
                            $('#currentCourse').html('<option value="">Select Student ID First</option>');
                        }
                    } catch (e) {
                        alert("Error: Unable to parse server response.");
                        console.error(e);
                    }
                });
            });

            $('#adminSwitchClassForm').submit(function (e) {
                e.preventDefault();
                let studentID = $('#studentID').val();
                let currentCourseID = $('#currentCourse').val();
                let newCourseID = $('#newCourse').val();

                if (!studentID || !currentCourseID || !newCourseID) {
                    alert('All fields are required.');
                    return;
                }

                $.post('database/switchClass_admin_DB.php', {
                    action: 'switchCourse',
                    studentID: studentID,
                    currentCourseID: currentCourseID,
                    newCourseID: newCourseID
                }, function (response) {
                    try {
                        let res = JSON.parse(response);
                        alert(res.message);
                        if (res.success) {
                            $('#adminSwitchClassForm')[0].reset();
                            $('#currentCourse').html('<option value="">Select Student ID First</option>');
                        }
                    } catch (e) {
                        alert("Error: Unable to parse server response.");
                        console.error(e);
                    }
                });
            });
        });
    </script>
</body>
</html>
