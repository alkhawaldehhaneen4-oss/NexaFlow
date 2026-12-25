<?php
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $sql = "INSERT INTO project_proposals
    (project_title, project_description, project_objectives, project_requirements)
    VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssss",
        $_POST['project_title'],
        $_POST['project_description'],
        $_POST['project_objectives'],
        $_POST['project_requirements']
    );

    if ($stmt->execute()) {
        header("Location: ../../success.html");
        exit;
    } else {
        echo "Database error";
    }
}
?>
