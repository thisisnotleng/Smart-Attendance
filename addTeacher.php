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
$facultyName = $fdo->getFacultyNameById($dbo, $facid);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Teacher</title>
    <link rel="stylesheet" href="css/studentREG.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Staatliches&display=swap" rel="stylesheet">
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
            <h2 id="stuREGTitle">Add Teacher</h2>
            <form id="teacherForm">
                <div class="input-group">
                    <label for="teacherName">Teacher Name:</label>
                    <input type="text" id="teacherName" name="teacherName" required>
                </div>

                <div class="input-group">
                    <label for="username">Username:</label>
                    <input type="text" id="teacherUsername" name="teacherUsername" required>
                </div>

                <div class="input-group">
                    <label for="password">Password:</label>
                    <input type="password" id="teacherPassword" name="teacherPassword" required>
                </div>

                <div class="input-group">
                    <label for="email">Email:</label>
                    <input type="email" id="teacherEmail" name="teacherEmail" required>
                </div>

                <div class="input-group">
                    <button type="submit" class="register-btn">Add Teacher</button>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <div class="faculty-info">
            <p id="facultyName"><?php echo "© WOLS2025"; ?></p>
        </div>
    </footer>

    <script src="js/jquery.js"></script>
    <script>
        $(document).ready(function () {
            $('#teacherForm').submit(function (event) {
                event.preventDefault();

                var teacherName = $('#teacherName').val();
                var teacherUsername = $('#teacherUsername').val();
                var teacherPassword = $('#teacherPassword').val();
                var teacherEmail = $('#teacherEmail').val();

                if (!teacherName || !teacherUsername || !teacherPassword || !teacherEmail) {
                    alert("Please fill out all fields.");
                    return;
                }

                $.ajax({
                    url: 'database/add_teacher_DB.php',
                    type: 'POST',
                    data: {
                        teacherName: teacherName,
                        teacherUsername: teacherUsername,
                        teacherPassword: teacherPassword,
                        teacherEmail: teacherEmail
                    },
                    success: function (response) {
                        try {
                            if (typeof response !== "string") {
                                response = JSON.stringify(response);
                            }
                            var res = JSON.parse(response);
                            if (res.success) {
                                alert("Teacher successfully added!");
                                $('#teacherForm')[0].reset();
                            } else {
                                alert("Failed to add teacher: " + res.message);
                            }
                        } catch (e) {
                            console.error("Response parsing error:", e);
                            alert("An error occurred while processing the request.");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.error("AJAX Error: ", textStatus, errorThrown);
                        alert("An error occurred: " + textStatus);
                    }
                });
            });
        });
    </script>
</body>
</html>
