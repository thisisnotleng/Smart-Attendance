<?php
require_once "database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action']) && $_POST['action'] === 'removeClass') {
    $courseID = $_POST['courseID'] ?? null;

    if (!$courseID) {
        echo json_encode(["success" => false, "message" => "Invalid course ID"]);
        exit;
    }

    try {
        $dbo = new Database();
        $conn = $dbo->conn;

        // Start transaction
        $conn->beginTransaction();

        // 1. Remove students registered for this course
        $stmt = $conn->prepare("DELETE FROM course_registration WHERE course_id = ?");
        $stmt->execute([$courseID]);

        // 2. Remove course allotments
        $stmt = $conn->prepare("DELETE FROM course_allotment WHERE course_id = ?");
        $stmt->execute([$courseID]);

        // 3. Remove the course itself
        $stmt = $conn->prepare("DELETE FROM course_details WHERE id = ?");
        $stmt->execute([$courseID]);

        // Commit transaction
        $conn->commit();

        echo json_encode(["success" => true]);
    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
    }
}
