<?php
session_start();

if (isset($_SESSION['deleted_student'])) {
    $students = json_decode(file_get_contents("students.json"), true);
    $students[] = $_SESSION['deleted_student'];

    file_put_contents("students.json", json_encode($students, JSON_PRETTY_PRINT));

    unset($_SESSION['deleted_student']);
    unset($_SESSION['deleted_time']);
}

header("Location: table.php");
exit;