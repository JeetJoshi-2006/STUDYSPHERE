<?php
session_start();
include 'db.php';

// Only admin can access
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
    die("Access denied. Admins only.");
}

// Get the user ID to delete
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $delete_id = intval($_GET['id']);

    // Prevent admin from deleting themselves
    if ($delete_id === $user_id) {
        header("Location: admin_dashboard.php?msg=" . urlencode("You cannot delete yourself."));
        exit();
    }

    // Delete the user
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        // Optionally, delete their enrollments
        $stmt2 = $conn->prepare("DELETE FROM enrollments WHERE user_id=?");
        $stmt2->bind_param("i", $delete_id);
        $stmt2->execute();
        $stmt2->close();

        header("Location: admin_dashboard.php?msg=" . urlencode("User deleted successfully."));
        exit();
    } else {
        header("Location: admin_dashboard.php?msg=" . urlencode("Error deleting user."));
        exit();
    }
} else {
    header("Location: admin_dashboard.php");
    exit();
}
?>
