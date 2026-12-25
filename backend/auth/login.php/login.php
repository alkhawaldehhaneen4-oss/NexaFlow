<!DOCTYPE html>

<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
      
      
session_start();
require_once "../config/db.php";

$student_id = $_POST['student_id'];
$password   = $_POST['password'];

$sql = "SELECT * FROM users WHERE student_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password_hash'])) {
        $_SESSION['student_id'] = $user['student_id'];
        $_SESSION['user_type']  = $user['user_type'];

        header("Location: ../../frontend/dashboard.html");
        exit;
    }
}

echo "بيانات الدخول غير صحيحة";

        
        ?>
    </body>
</html>
