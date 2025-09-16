<?php
session_start();
if (isset($_SESSION['current_user'])) {
    header("Location: home.php"); // Redirect if user is already logged in
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/loader.css">
    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dangrek&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
    <title>Login Page</title>
</head>
<body>
    <!-- Branding Section (Logo and Brand Name) -->
    <div class="branding">
        <img src="images/test_logo.png" alt="Brand Logo" class="brand-logo">
        <h1 class="brand-name">សាលាពិភពភាសាអន្តរជាតិ</h1>
    </div>

    <!-- Login Form -->
    <div class="loginform">
        <div class="inputgroup topmarginlarge">
            <input type="text" id="txtUsername" required>
            <label for="txtUsername" id="lblUsername">USER NAME</label>
        </div>

        <div class="inputgroup topmarginlarge">
            <input type="password" id="txtPassword" required>
            <label for="txtPassword" id="lblPassword">PASSWORD</label>
        </div>
        
        <div class="divcallforaction topmarginlarge">
            <button class="btnlogin inactivecolor" id="btnLogin">LOGIN</button>
        </div>

        <!-- Error Message -->
        <div class="diverror topmarginlarge" id="diverror">
            <label class="errormessage" id="errormessage">ERROR GOES HERE</label>
        </div>
    </div>

    <!-- Lock Screen (for loading spinner) -->
    <div class="lockscreen" id="lockscreen">
        <div class="spinner" id="spinner"></div>
        <label class="lblwait topmargin" id="lblwait">PLEASE WAIT</label>
    </div>

    <!-- Scripts -->
    <script src="js/jquery.js"></script>
    <script src="js/login.js"></script>
</body>
</html>
