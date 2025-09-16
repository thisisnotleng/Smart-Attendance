<?php
session_start();

// If session does not exist, redirect to login page
if (!isset($_SESSION["current_user"])) {
    header("Location: login.php");
    exit();
}

// Retrieve the current faculty ID from session
$facid = $_SESSION["current_user"];

// Include database and faculty details files
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";
require_once $path . "/attendanceapp/database/facultyDetails.php";

// Create an instance of the database and faculty details class
$dbo = new Database();
$fdo = new faculty_details();

// Retrieve faculty name for display (using your existing function)
$facultyName = $fdo->getFacultyNameById($dbo, $facid);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Registration</title>
    <link rel="stylesheet" href="css/courseReg.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dangrek&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Staatliches&display=swap" rel="stylesheet">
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
            <h2 id="courseREGTitle">Course Registration</h2>
            <!-- This form will be handled via AJAX -->
            <form id="courseRegistrationForm">
                <div class="input-group">
                    <label for="courseName">Course Name:</label>
                    <input type="text" id="courseName" name="courseName" required>
                </div>
                <div class="input-group">
                    <label for="shortcutName">Shortcut Name:</label>
                    <input type="text" id="shortcutName" name="shortcutName" required>
                </div>
                <div class="input-group">
                    <button type="submit" class="register-btn">Register Course</button>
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
                <!-- <p id="facultyName"><?php echo $facultyName; ?></p> -->
                <!-- <a href="ajaxhandler/logoutAjax.php"><i class="fas fa-sign-out-alt"></i></a> -->
            <!-- </div> -->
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
            // Intercept course registration form submission
            $('#courseRegistrationForm').submit(function (event) {
                event.preventDefault(); // Prevent default form submission
                
                // Capture form data
                var courseName = $('#courseName').val();
                var shortcutName = $('#shortcutName').val();
                
                if (!courseName || !shortcutName) {
                    alert("Please fill out all fields.");
                    return;
                }

                // Send data to the PHP script via AJAX
                $.ajax({
                    url: 'database/course_reg_DB.php', // Ensure the correct path
                    type: 'POST',
                    data: {
                        courseName: courseName,
                        shortcutName: shortcutName
                    },
                    success: function(response) {
                        // Parse the JSON response from PHP
                        try {
                            var res = JSON.parse(response);
                            if (res.success) {
                                // alert('Course registered and assigned successfully!');
                                showToast("Course Created Successfully!", "success");
                                // Optionally, reset the form
                                $('#courseRegistrationForm')[0].reset();
                            } else {
                                // alert('Registration failed: ' + res.message);
                                showToast("Course Creation Failed!", "error")
                            }
                        } catch (error) {
                            console.error("Error parsing response:", error);
                            // alert("An error occurred while processing your course registration.");
                            showToast("An error occured!", "error")
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error("AJAX Error details:");
                        console.error("Status: " + textStatus);
                        console.error("Error Thrown: " + errorThrown);
                        console.error("Response Text: " + jqXHR.responseText);
                        alert('An error occurred: ' + textStatus + ' - ' + errorThrown);
                    }
                });
            });
        });
    </script>
</body>
</html>
