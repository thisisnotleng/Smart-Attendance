<?php
$path = $_SERVER['DOCUMENT_ROOT'];
require_once $path . "/attendanceapp/database/database.php";

$dbo = new Database();

// ---------- Create Tables (exact as exported) ----------
$queries = [

    "attendance_details" => "CREATE TABLE IF NOT EXISTS attendance_details (
        faculty_id int(11) NOT NULL,
        course_id int(11) NOT NULL,
        student_id int(11) NOT NULL,
        on_date date NOT NULL,
        status varchar(10),
        PRIMARY KEY(faculty_id, course_id, student_id, on_date)
    )",

    "course_allotment" => "CREATE TABLE IF NOT EXISTS course_allotment (
        faculty_id int(11) NOT NULL,
        course_id int(11) NOT NULL,
        PRIMARY KEY(faculty_id, course_id)
    )",

    "course_details" => "CREATE TABLE IF NOT EXISTS course_details (
        id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        code varchar(20) UNIQUE,
        title varchar(50)
    )",

    "course_registration" => "CREATE TABLE IF NOT EXISTS course_registration (
        student_id int(11) NOT NULL,
        course_id int(11) NOT NULL,
        PRIMARY KEY(student_id, course_id)
    )",

    "faculty_details" => "CREATE TABLE IF NOT EXISTS faculty_details (
        id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        user_name varchar(20) UNIQUE,
        name varchar(100),
        password varchar(50),
        user_type varchar(10) NOT NULL,
        email varchar(255) NOT NULL
    )",

    "parent_details" => "CREATE TABLE IF NOT EXISTS parent_details (
        id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        student_id int(11),
        parent_name varchar(100),
        telegram_chat_id bigint(20)
    )",

    "shared_record" => "CREATE TABLE IF NOT EXISTS shared_record (
        id int(255) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        sheet_name varchar(255) NOT NULL,
        email varchar(255) NOT NULL,
        shared_count int(255) NOT NULL
    )",

    "student_details" => "CREATE TABLE IF NOT EXISTS student_details (
        student_id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        id varchar(20) NOT NULL,
        name varchar(50)
    )"
];

foreach ($queries as $name => $sql) {
    try {
        $dbo->conn->exec($sql);
        echo "<br>$name table created successfully!";
    } catch (PDOException $e) {
        echo "<br>Error creating $name: " . $e->getMessage();
    }
}

// ---------- Insert Admin Account ----------
try {
    $dbo->conn->exec("DELETE FROM faculty_details WHERE user_name='admin'");
    $insertAdmin = "INSERT INTO faculty_details 
        (id, user_name, password, name, user_type, email) 
        VALUES (1, 'admin', 'admin', 'Admin', 'admin', 'admin@wols.com')";
    $dbo->conn->exec($insertAdmin);
    echo "<br>Admin account created successfully!";
} catch (PDOException $e) {
    echo "<br>Error inserting admin: " . $e->getMessage();
}
?>
