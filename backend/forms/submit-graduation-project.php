<?php
require_once "../config/db.php";
require_once "../auth/check_login.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../graduation.html");
    exit;
}

$project_title = $_POST['project_title'] ?? '';
$project_description = $_POST['project_description'] ?? '';
$project_objectives = $_POST['project_objectives'] ?? '';
$project_requirements = $_POST['project_requirements'] ?? '';

$student1_name = $_POST['student1_name'] ?? '';
$student1_email = $_POST['student1_email'] ?? '';

$student2_name = $_POST['student2_name'] ?? '';
$student2_email = $_POST['student2_email'] ?? '';

$student3_name = $_POST['student3_name'] ?? '';
$student3_email = $_POST['student3_email'] ?? '';

$supervisor_name = $_POST['supervisor_name'] ?? '';
$supervisor_email = $_POST['supervisor_email'] ?? '';

$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare("
    INSERT INTO project_proposals 
    (student_id, project_title, project_description, status)
    VALUES (?, ?, ?, 'pending')
");

$stmt->bind_param(
    "iss",
    $student_id,
    $project_title,
    $project_description
);

$stmt->execute();

$stmt->close();
$conn->close();

header("Location: ../success.html");
exit;
