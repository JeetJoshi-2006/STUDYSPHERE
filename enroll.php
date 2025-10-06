<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"]) || !isset($_GET['course_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$course_id = intval($_GET['course_id']);

// Prevent duplicate enrollment
$stmt = $conn->prepare("SELECT * FROM enrollments WHERE user_id=? AND course_id=?");
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    header("Location: courses.php?error=1");
    exit();
}

// Insert enrollment
$stmt = $conn->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();

header("Location: courses.php?success=1");
exit();
?>
