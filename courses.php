<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch all courses
$courses = $conn->query("SELECT * FROM courses");

// Fetch user's existing enrollments
$enrolled_courses = [];
$enrolled = $conn->prepare("SELECT course_id FROM enrollments WHERE user_id=?");
$enrolled->bind_param("i", $user_id);
$enrolled->execute();
$result = $enrolled->get_result();
while($row = $result->fetch_assoc()) {
    $enrolled_courses[] = $row['course_id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Select a Course | STUDYSPHERE</title>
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
    }

    h2 { color: #5e3d1f; margin-top: 0; }
    p { color: #333; }

    a.enroll, span.enrolled {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 16px;
      border-radius: 6px;
      text-decoration: none;
      transition: background-color 0.3s;
    }

    a.enroll {
      background-color: #6a4c2d;
      color: white;
    }

    a.enroll:hover {
      background-color: #51351c;
    }

    span.enrolled {
      background-color: #aaa;
      color: #fff;
    }

    .msg {
      text-align: center;
      color: green;
      font-weight: bold;
      padding: 10px;
    }
  </style>
</head>
<body>

<h1>Select a Course</h1>
<nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="mycourses.php">My Courses</a> |
    <a href="logout.php">Logout</a>
</nav>

<?php if (isset($_GET['success'])): ?>
    <div class="msg">Successfully enrolled in the course!</div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="msg" style="color:red;">Already enrolled or error occurred.</div>
<?php endif; ?>

<div class="course-container">
<?php while ($course = $courses->fetch_assoc()): ?>
    <div class="course-card">
        <h2><?php echo htmlspecialchars($course["course_name"]); ?></h2>
        <p><?php echo htmlspecialchars($course["description"]); ?></p>
        <?php if (in_array($course['id'], $enrolled_courses)): ?>
            <span class="enrolled">Already Enrolled</span>
        <?php else: ?>
            <a class="enroll" href="enroll.php?course_id=<?php echo $course["id"]; ?>">Enroll Now</a>
        <?php endif; ?>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>
