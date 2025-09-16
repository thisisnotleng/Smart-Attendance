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

// Fetch all courses from course_details
$query = "SELECT id, title FROM course_details";
$stmt = $dbo->conn->prepare($query);
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Remove Class</title>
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
            <h2 id="removeClassTitle">Remove Class</h2>

            <form id="removeClassForm">
                <div class="input-group">
                    <label for="courseSelect">Select Course:</label>
                    <select id="courseSelect" name="courseSelect" required>
                        <option value="">-- Select a course --</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?= htmlspecialchars($course['id']); ?>">
                                <?= htmlspecialchars($course['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group">
                    <button type="submit" class="switch-btn" style="background-color: #dc3545;">
                        <i class="fas fa-trash"></i> Remove Class
                    </button>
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
            $('#removeClassForm').on('submit', function (e) {
                e.preventDefault();

                const courseID = $('#courseSelect').val();
                if (!courseID) {
                    showToast("Please select a course.", "error");
                    return;
                }

                if (!confirm("Are you sure you want to remove this class? This action cannot be undone.")) {
                    return;
                }

                $.ajax({
                    url: 'database/removeClass_DB.php',
                    type: 'POST',
                    data: { action: 'removeClass', courseID: courseID },
                    success: function (response) {
                        try {
                            const res = JSON.parse(response);
                            if (res.success) {
                                showToast("Class removed successfully!", "success");
                                $('#removeClassForm')[0].reset();
                                $("#courseSelect option[value='" + courseID + "']").remove();
                            } else {
                                showToast(res.message, "error");
                            }
                        } catch (e) {
                            showToast("Response error!", "error");
                        }
                    },
                    error: function () {
                        showToast("Class removal failed!", "error");
                    }
                });
            });
        });
    </script>
</body>
</html>
