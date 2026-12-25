<?php
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $sql = "INSERT INTO free_courses
    (student_name, student_id, college, major, course_name, course_code, section_number,
     course_hours, request_date, advisor, head_department)
    VALUES (?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssisss",
        $_POST['student_name'],
        $_POST['student_id'],
        $_POST['college'],
        $_POST['major'],
        $_POST['course_name'],
        $_POST['course_code'],
        $_POST['section_number'],
        $_POST['course_hours'],
        $_POST['request_date'],
        $_POST['advisor'],
        $_POST['head_department']
    );

    if ($stmt->execute()) {
        header("Location: ../../success.html");
        exit;
    } else {
        echo "Error saving request";
    }
}
?>
