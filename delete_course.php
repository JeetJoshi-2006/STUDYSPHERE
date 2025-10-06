<?php
session_start();
include 'db.php';

// Only logged-in users
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Check if admin
$stmt = $conn->prepare("SELECT is_admin FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($is_admin);
$stmt->fetch();
$stmt->close();

if ($is_admin != 1) {
    die("Access denied. Only admins can delete courses.");
}

// Check course ID
if (isset($_GET['id'])) {
    $course_id = intval($_GET['id']); // sanitize input

    // Delete course
    $stmt = $conn->prepare("DELETE FROM courses WHERE id=?");
    $stmt->bind_param("i", $course_id);

    if ($stmt->execute()) {
        $stmt->close();
        // Redirect back to admin dashboard
        header("Location: admin_dashboard.php?msg=Course+deleted");
        exit();
    } else {
        echo "Error deleting course.";
    }
} else {
    die("Course ID not specified.");
}
?>
