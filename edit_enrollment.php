<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$course_id = intval($_GET['course_id']);

// Fetch current enrollment
$stmt = $conn->prepare("SELECT notes FROM enrollments WHERE user_id=? AND course_id=?");
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: mycourses.php");
    exit();
}

$enrollment = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $notes = trim($_POST['notes']);
    $update = $conn->prepare("UPDATE enrollments SET notes=? WHERE user_id=? AND course_id=?");
    $update->bind_param("sii", $notes, $user_id, $course_id);
    $update->execute();
    header("Location: mycourses.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Enrollment</title></head>
<body>
<h2>Edit Enrollment Notes</h2>
<form method="POST">
    <textarea name="notes"><?php echo htmlspecialchars($enrollment['notes']); ?></textarea>
    <button type="submit">Update</button>
</form>
<a href="mycourses.php">Back</a>
</body>
</html>
