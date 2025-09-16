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

// Now you can send both the faculty ID and the faculty name
// echo "Faculty ID: " . $facid . "<br>";
// echo "Faculty Name: " . $facultyName;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dangrek&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
    <!-- Include jQuery library before your script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include your custom JS file after jQuery -->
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
            <h1 id="attendanceTitle">WOLS 1.0 Attendance APP</h1>
    </div>
    <main>
        <div class="feature-container">
            <div class="feature" id="openAttendance">
                <i class="fas fa-calendar-check"></i> <p>Attendance</p>
            </div>
            <div class="feature" id="addClass">
                <i class="fas fa-chalkboard-teacher"></i> <p>Create Class</p>
            </div>
            <div class="feature" id="addStudent">
                <i class="fas fa-user"></i> <p>Add Student</p>
            </div>
            <div class="feature" id="switchClass">
                <i class="fa-solid fa-repeat"></i> <p>Switch Class</p>
            </div>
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
