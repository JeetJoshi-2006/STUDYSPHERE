<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["event_name"]);
    $date = $_POST["event_date"];
    $desc = trim($_POST["event_desc"]);

    if ($name && $date) {
        $stmt = $conn->prepare("INSERT INTO events (user_id, event_name, event_date, event_desc) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $name, $date, $desc);
        $stmt->execute();
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Please fill in all required fields');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Event</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
<h2>Add Event</h2>
<form method="POST">
    <input type="text" name="event_name" placeholder="Event Name" required>
    <input type="date" name="event_date" required>
    <textarea name="event_desc" placeholder="Description"></textarea>
    <button type="submit">Add Event</button>
</form>
<a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
