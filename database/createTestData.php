// database/createTestData.php

include_once $path."/attendanceapp/database/database.php"; // Include database connection

// Check for successful connection to the database
if (!$dbo) {
    die("Database connection failed.");
}

try {
    // Insert teacher
    $insertTeacher = "INSERT INTO faculty_details (user_name, name, password)
                      VALUES ('testtele', 'Test Telegram', '123')";
    $dbo->conn->exec($insertTeacher);

    // Get teacher ID
    $teacherId = $dbo->conn->lastInsertId();

    // Insert course allotment for the teacher
    $insertCourseAllotment = "INSERT INTO course_allotment (faculty_id, course_id, session_id)
                               VALUES ($teacherId, 1, 1)";
    $dbo->conn->exec($insertCourseAllotment);

    // Insert two students
    $insertStudents = "INSERT INTO student_details (roll_no, name)
                       VALUES ('CSB21021', 'Student A'), ('CSB21022', 'Student B')";
    $dbo->conn->exec($insertStudents);

    // Get the IDs of the students
    $studentAId = $dbo->conn->lastInsertId(); // This gets 'Student A's ID
    $studentBId = $studentAId + 1; // Assuming Student B ID is the next one

    // Register the students in the course
    $insertRegistrations = "INSERT INTO course_registration (student_id, course_id, session_id)
                            VALUES ($studentAId, 1, 1), ($studentBId, 1, 1)";
    $dbo->conn->exec($insertRegistrations);

    echo "Test teacher and students have been added successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
