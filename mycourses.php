<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch enrolled courses
$stmt = $conn->prepare("
    SELECT e.course_id, c.course_name, c.description
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.user_id=?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Courses | STUDYSPHERE</title>
<style>
    body {
        background-image: url(bg2.png);
        font-family: Arial, sans-serif;
        margin: 0; padding: 0;
    }

    h1 {
        text-align: center;
        padding: 20px;
        color: #3e2f1c;
        background-color: #deb887;
        margin: 0;
    }

    nav {
        text-align: center;
        background-color: #f8e3c8;
        padding: 10px;
    }

    nav a {
        color: #6a4c2d;
        margin: 0 8px;
        text-decoration: none;
    }

    nav a:hover {
        text-decoration: underline;
    }

    .course-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
        padding: 30px;
        max-width: 800px;
        margin: auto;
    }

    .course-card {
        background-color: #fff8ee;
        border: 1px solid #d8b58b;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    h2 {
        color: #5e3d1f;
        margin: 0;
    }

    p {
        color: #333;
    }

    .actions {
        margin-top: 10px;
    }

    .actions a {
        display: inline-block;
        margin-right: 10px;
        background-color: #6a4c2d;
        color: #fff;
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        transition: background-color 0.3s;
    }

    .actions a:hover {
        background-color: #51351c;
    }

    .msg {
        text-align: center;
        font-weight: bold;
        padding: 10px;
        color: green;
    }

    .no-courses {
        text-align: center;
        padding: 40px;
        font-size: 18px;
        color: #5e3d1f;
    }
</style>
</head>
<body>

<h1>My Courses</h1>
<nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="courses.php">Available Courses</a> |
    <a href="logout.php">Logout</a>
</nav>

<div class="course-container">
<?php if($result->num_rows > 0): ?>
    <?php while($course = $result->fetch_assoc()): ?>
        <div class="course-card">
            <h2><?php echo htmlspecialchars($course['course_name']); ?></h2>
            <p><?php echo htmlspecialchars($course['description']); ?></p>
            <div class="actions">
                <a href="unenroll.php?course_id=<?php echo $course['course_id']; ?>" onclick="return confirm('Are you sure you want to unenroll?')">Unenroll</a>
                <!-- Optional: Edit notes link -->
                <!-- <a href="edit_enrollment.php?course_id=<?php echo $course['course_id']; ?>">Edit Notes</a> -->
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="no-courses">You are not enrolled in any courses yet. <a href="courses.php">Enroll now!</a></div>
<?php endif; ?>
</div>

</body>
</html>
