<?php
require_once '../config/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request');
}
$day          = $_POST['day'] ?? '';
$date         = $_POST['date'] ?? '';
$reason       = $_POST['reason'] ?? '';
$doctor_name  = $_POST['doctor_name'] ?? '';


$attachment = null;


if (!empty($_FILES['attachment']['name'])) {
    $uploadDir = '../uploads/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = time() . '_' . basename($_FILES['attachment']['name']);
    $targetPath = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['attachment']['tmp_name'], $targetPath)) {
        $attachment = $fileName;
    }
}

$sql = "INSERT INTO absence_forms 
        (day, date, reason, doctor_name, attachment)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssss",
    $day,
    $date,
    $reason,
    $doctor_name,
    $attachment
);

if ($stmt->execute()) {
    header("Location: ../lectures.html?success=1");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();


