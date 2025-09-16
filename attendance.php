<?php
session_start();

// If session does not exist, redirect to login page
if (!isset($_SESSION["current_user"])) {
    header("Location: login.php");
    exit();
}

// Retrieve faculty ID
$facid = $_SESSION["current_user"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/attendance.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <div class="page">
        <div class="header-area">
            <div class="branding-area">
                <div class="logo"><img src="images/test_logo.png" alt="Logo"></div>
                <div class="brand-name">សាលាពិភពភាសាអន្តរជាតិ</div>
            </div>
            <div id="header_id" class="logo-area"> <h2 class="session-title">សម្រង់វត្តមានប្រចាំថ្ងៃ</h2></div>
            <!-- <div class="logout-area"><button class="btnlogout" id="btnLogout">LOGOUT</button></div> -->
        </div>

        <!-- Removed the session selection area as it's no longer needed -->
        <div class="classlist-area" id="classlistarea">
            <!-- The courses will be populated here directly -->
        </div>

        <div class="classdetails-area" id="classdetailsarea">
            <!-- When a course is selected, show the details -->
        </div>

        <div class="studentlist-area" id="studentlistarea">
            <!-- Students will be populated here once a course is selected -->
        </div>
    </div>

    <div id="fullscreenLoader" class="fullscreen-loader-overlay">
        <!-- <div class="fullscreen-loader"></div> -->
         <div class="loader"></div>
    </div>



    <!-- Pop Up Message -->
<!-- Add somewhere in your HTML -->
    <!-- <div class="modal fade" id="msgModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Message</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="msgModalBody">
            Message goes here
        </div>
        </div>
    </div>
    </div> -->

    <!-- Toast container -->
    <div id="toast" 
        style="position: fixed; bottom: 20px; right: 20px; 
                background: #333; color: #fff; padding: 12px 20px; 
                border-radius: 8px; display: none;">
    </div>






    <!-- Hidden inputs to store faculty ID and selected course ID -->
    <input type="hidden" id="hiddenFacId" value="<?php echo($facid) ?>">
    <input type="hidden" id="hiddenSelectedCourseID" value="-1">

    <script src="js/jquery.js"></script>
    <script src="js/attendance.js"></script>
</body>
</html>
