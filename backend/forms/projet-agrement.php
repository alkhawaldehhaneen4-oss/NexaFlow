<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $project_title = $_POST['project_title'];
    $supervisor = $_POST['supervisor'];
    $supervisor_email = $_POST['supervisor_email'];

    $s1_name = $_POST['s1_name'];
    $s1_faculty = $_POST['s1_faculty'];
    $s1_major = $_POST['s1_major'];
    $s1_email = $_POST['s1_email'];

    $s2_name = $_POST['s2_name'];
    $s2_faculty = $_POST['s2_faculty'];
    $s2_major = $_POST['s2_major'];
    $s2_email = $_POST['s2_email'];

    $s3_name = $_POST['s3_name'];
    $s3_faculty = $_POST['s3_faculty'];
    $s3_major = $_POST['s3_major'];
    $s3_email = $_POST['s3_email'];

    $meeting_time = $_POST['meeting_time'];
    $meeting_day = $_POST['meeting_day'];

    $sql = "INSERT INTO project_agreements
    (project_title, supervisor, supervisor_email,
     s1_name, s1_faculty, s1_major, s1_email,
     s2_name, s2_faculty, s2_major, s2_email,
     s3_name, s3_faculty, s3_major, s3_email,
     meeting_time, meeting_day)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssssssssssssss",
        $project_title,
        $supervisor,
        $supervisor_email,
        $s1_name,
        $s1_faculty,
        $s1_major,
        $s1_email,
        $s2_name,
        $s2_faculty,
        $s2_major,
        $s2_email,
        $s3_name,
        $s3_faculty,
        $s3_major,
        $s3_email,
        $meeting_time,
        $meeting_day
    );

    if ($stmt->execute()) {
        echo "Project Agreement submitted successfully ✅";
    } else {
        echo "Database Error";
    }
}
?>

