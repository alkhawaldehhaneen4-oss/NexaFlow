<?php
$conn = new mysqli("localhost", "root", "", "forms_db");

if ($conn->connect_error) {
    die("DB Error");
}
?>
