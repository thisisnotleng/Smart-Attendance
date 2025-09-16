<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";
require_once $path . "/attendanceapp/database/facultyDetails.php";

$action = $_REQUEST["action"];
if (!empty($action)) {
    if ($action == "verifyUser") {
        $un = $_POST["user_name"];
        $pw = $_POST["password"];

        $dbo = new Database();
        $fdo = new faculty_details();
        $rv = $fdo->verifyUser($dbo, $un, $pw);

        if ($rv['status'] == "ALL OK") {
            session_start();
            $_SESSION['current_user'] = $rv['id'];
            $_SESSION['user_type'] = $rv['user_type'];  // Add this line
        }

        echo json_encode($rv);
    }
}
?>
