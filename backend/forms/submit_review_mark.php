<?php
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

$sql = "INSERT INTO review_marks (
semester, academic_year, course_name, course_no, section_no, before_mark,
b_first, b_second, b_participation, b_final, b_total_num, b_total_text,
reason,
a_first, a_second, a_participation, a_final, a_total_num, a_total_text,
teacher_name
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
"ssssssssssssssssssss",
$_POST['semester'],
$_POST['academic_year'],
$_POST['course_name'],
$_POST['course_no'],
$_POST['section_no'],
$_POST['before_mark'],
$_POST['b_first'],
$_POST['b_second'],
$_POST['b_participation'],
$_POST['b_final'],
$_POST['b_total_num'],
$_POST['b_total_text'],
$_POST['reason'],
$_POST['a_first'],
$_POST['a_second'],
$_POST['a_participation'],
$_POST['a_final'],
$_POST['a_total_num'],
$_POST['a_total_text'],
$_POST['teacher_name']
);

if ($stmt->execute()) {
    header("Location: ../../success.html");
    exit;
} else {
    echo "Database Error";
}
}
?>
