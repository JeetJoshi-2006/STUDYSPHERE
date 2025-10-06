<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$course_id = intval($_GET['course_id']);

$stmt = $conn->prepare("DELETE FROM enrollments WHERE user_id=? AND course_id=?");
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();

header("Location: mycourses.php");
exit();
?>
