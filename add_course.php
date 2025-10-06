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

// Handle adding new course
$msg = '';
if (isset($_POST['add_course'])) {
    $course_name = trim($_POST['course_name']);
    $description = trim($_POST['description']);

    if (!empty($course_name)) {
        $stmt = $conn->prepare("INSERT INTO courses (course_name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $course_name, $description);
        if ($stmt->execute()) {
            $msg = "Course added successfully!";
        } else {
            $msg = "Error adding course: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $msg = "Course name cannot be empty!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Course - Admin | STUDYSPHERE</title>
<style>
body { font-family: Arial, sans-serif; background-color: #fdf6e3; margin:0; padding:0; }
h1 { background-color: #deb887; color: #3e2f1c; padding: 20px; text-align: center; margin:0; }
.container { max-width: 600px; margin: 50px auto; padding: 30px; background-color: #fff8ee; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
input, textarea, button { width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: 1px solid #d8b58b; }
button { background-color: #6a4c2d; color: white; font-weight: bold; border: none; cursor: pointer; }
button:hover { background-color: #51351c; }
.msg { color: green; font-weight: bold; margin-bottom: 15px; text-align:center; }
a { text-decoration:none; color:#6a4c2d; font-weight:bold; }
a:hover { text-decoration:underline; }
</style>
</head>
<body>

<h1>Add New Course</h1>
<div class="container">
    <?php if(!empty($msg)): ?>
        <div class="msg"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="course_name" placeholder="Course Name" required>
        <textarea name="description" rows="4" placeholder="Course Description"></textarea>
        <button type="submit" name="add_course">Add Course</button>
    </form>

    <p><a href="admin_dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>
