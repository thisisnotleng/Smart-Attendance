<?php
session_start();

// Redirect to login if session is not set
if (!isset($_SESSION["current_user"])) {
    header("Location: login.php");
    exit();
}

// Retrieve faculty ID
$facid = $_SESSION["current_user"];

// Include required files
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";
require_once $path . "/attendanceapp/database/facultyDetails.php";

// Create database and faculty details instances
$dbo = new Database();
$fdo = new faculty_details();

// Get faculty name
$facultyName = $fdo->getFacultyNameById($dbo, $facid);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dangrek&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/home.js"></script>
</head>
<body>
    <header>
        <div class="logo">
            <img src="images/test_logo.png" alt="School Logo">
        </div>
        <div class="brand-name">
            សាលាពិភពភាសាអន្តរជាតិ
        </div>
        <div class="display-user-name">
            <i class="fas fa-user" id="profile-icon"></i> <?php echo $facultyName; ?>
        </div>
    </header>
    <div class="title">
        <h1 id="attendanceTitle">WOLS 1.0 Admin Dashboard</h1>
    </div>
    <main>
        <div class="feature-container">
            <div class="feature" id="btnAddTeacher">
                <i class="fas fa-user-plus"></i> <p>Add Teacher</p>
            </div>
            <script src="js/jquery.js"></script>
            <script>
                $(document).ready(function () {
                    $('#btnAddTeacher').on('click', function () {
                        window.location.href = 'addTeacher.php';
                    });
                });
            </script>

            

            <div class="feature" id="switchClassAdmin">
                <i class="fa-solid fa-repeat"></i> <p>Switch Class</p>
            </div>
                
            <script src="js/jquery.js"></script>
            <script>
                $(document).ready(function () {
                    $('#switchClassAdmin').on('click', function () {
                        window.location.href = 'switchClass_admin.php';
                    });
                });
            </script>


            <div class="feature" id="removeStudent">
                <i class="fas fa-user-minus"></i> <p>Remove Student</p>
            </div>
                        <script src="js/jquery.js"></script>
            <script>
                $(document).ready(function () {
                    $('#removeStudent').on('click', function () {
                        window.location.href = 'removeStudent_admin.php';
                    });
                });
            </script>

                <!-- New Remove Class feature -->
            <div class="feature" id="removeClass">
                <i class="fas fa-chalkboard"></i> <p>Remove Class</p>
            </div>
            <script>
                $(document).ready(function () {
                    $('#removeClass').on('click', function () {
                        window.location.href = 'removeClass.php';
                    });
                });
            </script>
        </div>
    </main>
    <footer>
        <div class="faculty-info">
            <div class="faculty-box">
                <p id="facultyName">Logout</p>
                <a href="#" id="btnLogout"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
    </footer>
    <script src="js/jquery.js"></script>
</body>
</html>
