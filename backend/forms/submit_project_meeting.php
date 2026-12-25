<?php
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $project_title   = $_POST['project_title'];
    $meeting_number  = $_POST['meeting_number'];
    $meeting_date    = $_POST['meeting_date'];

    $done = implode(" | ", [
        $_POST['done1'],
        $_POST['done2'],
        $_POST['done3'],
        $_POST['done4']
    ]);

    $next = implode(" | ", [
        $_POST['next1'],
        $_POST['next2'],
        $_POST['next3'],
        $_POST['next4']
    ]);

    $progress   = $_POST['progress'];
    $supervisor = $_POST['supervisor'];
    $hod        = $_POST['hod'];

    $sql = "INSERT INTO project_meetings
            (project_title, meeting_number, meeting_date, done_tasks, next_tasks, progress, supervisor, hod)
            VALUES (?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sisssiss",
        $project_title,
        $meeting_number,
        $meeting_date,
        $done,
        $next,
        $progress,
        $supervisor,
        $hod
    );

    if ($stmt->execute()) {
        header("Location: ../success.html");
        exit;
    } else {
        echo "Error saving meeting";
    }
}
?>
