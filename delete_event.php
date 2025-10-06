<?php
session_start();
include 'db.php';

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

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize input

    // If admin, allow deletion of any event
    if ($is_admin == 1) {
        $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
        $stmt->bind_param("i", $id);
    } else {
        // Regular user can only delete their own events
        $stmt = $conn->prepare("DELETE FROM events WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $id, $user_id);
    }

    if ($stmt->execute()) {
        $stmt->close();
        // Redirect based on role
        if ($is_admin == 1) {
            header("Location: admin_dashboard.php?msg=Event+deleted");
        } else {
            header("Location: dashboard.php?msg=Event+deleted");
        }
        exit();
    } else {
        echo "Error deleting event.";
    }
} else {
    die("Event ID not specified.");
}
?>
