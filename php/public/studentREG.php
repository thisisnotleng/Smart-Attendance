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

// Retrieve courses based on faculty and session
// Assuming $sessionid is available somehow, perhaps from URL or session
$sessionid = 1; // Example, replace with actual logic to get session ID
$courses = $fdo->getCoursesInASession($dbo, $facid);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="css/studentREG.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Staatliches&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dangrek&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="logo">
            <img src="images/test_logo.png" alt="School Logo">
        </div>
        <div class="brand-name">
            សាលាពិភពភាសាអន្តរជាតិ
        </div>
    </header>

    <main>
        <div class="form-container">
            <h2 id="stuREGTitle">Student Registration</h2>

            <!-- The form now doesn't have an action attribute since we're handling it with AJAX -->
            <form id="registrationForm">
                <div class="input-group">
                    <label for="studentID">Student ID:</label>
                    <input type="text" id="studentID" name="studentID" required>
                </div>

                <div class="input-group">
                    <label for="studentName">Student Name:</label>
                    <input type="text" id="studentName" name="studentName" required>
                </div>

                <div class="input-group">
                    <label for="course">Select Course:</label>
                    <select id="course" name="course" required>
                        <option value="">Select a course</option>
                        <?php foreach ($courses as $course) { ?>
                            <option value="<?php echo $course['title']; ?>"><?php echo $course['title']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="input-group">
                    <button type="submit" class="register-btn">Register</button>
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
            <!-- <div class="faculty-box"> -->
                <!-- <p id="facultyName"><?php echo "Logout"; ?></p> -->
                <!-- <a href="#" id="btnLogout"><i class="fas fa-sign-out-alt"></i></a> -->
            <!-- </div> -->
            <p id="facultyName"><?php echo "Copyright © WOLS2025"; ?></p>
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
        $(document).ready(function () {
            // Intercept form submission
            $('#registrationForm').submit(function (event) {
                event.preventDefault(); // Prevent default form submission
                
                // Capture form data
                var studentID = $('#studentID').val();
                var studentName = $('#studentName').val();
                var courseTitle = $('#course').val(); // Send the course title to the backend

                // Validate if fields are filled
                if (!studentID || !studentName || !courseTitle) {
                    // alert("Please fill out all fields.");
                    showToast("Please fill out all fields.", "error")
                    return;
                }

                // Send data to PHP script via AJAX
                $.ajax({
                    url: 'database/student_reg_DB.php', // Make sure the path to student_reg_DB.php is correct
                    type: 'POST', // Method to send data
                    data: {
                        studentID: studentID,
                        studentName: studentName,
                        course: courseTitle // Send course title (not course ID)
                    },
                    success: function(response) {
                        // Parse the JSON response from PHP
                        try {
                            var res = JSON.parse(response); // Try to parse the JSON response
                            if (res.success) {
                                // alert('Student successfully registered!');
                                showToast("Student successfully registered!", "success")
                                // Optionally, reset the form
                                $('#registrationForm')[0].reset();
                            } else {
                                // alert('Registration failed: ' + res.message);
                                showToast("Registration Failed: " + res.message, "error")
                            }
                        } catch (error) {
                            console.error("Error parsing response:", error);
                            // alert("An error occurred while processing your registration.");
                            showToast("An error occured!", "error")
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        // Log the error details for debugging
                        console.error("AJAX Error details:");
                        console.error("Status: " + textStatus);
                        console.error("Error Thrown: " + errorThrown);
                        console.error("Response Text: " + jqXHR.responseText);

                        // Alert the user about the actual error
                        alert('An error occurred: ' + textStatus + ' - ' + errorThrown);
                    }
                });
            });
        });
    </script>
</body>
</html>
