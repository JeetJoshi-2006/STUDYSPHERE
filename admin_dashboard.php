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

// Fetch all users
$users = $conn->query("SELECT id, username, mobile FROM users");

// Fetch all courses
$courses = $conn->query("SELECT * FROM courses");

// Fetch all events
$events = $conn->query("SELECT e.id, u.username, e.event_name, e.event_date 
                        FROM events e 
                        JOIN users u ON e.user_id = u.id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - STUDYSPHERE</title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #fdf6e3;
    margin: 0;
    padding: 0;
}

h1 { background-color: #deb887; color: #3e2f1c; padding: 20px; text-align: center; margin: 0; }

.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 30px;
    background-color: #fff8ee;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    position: relative;
}

h2 { color: #5e3d1f; margin-top: 0; margin-bottom: 15px; }

table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }

th, td { border: 1px solid #d8b58b; padding: 12px 15px; text-align: left; color: #333; }

th { background-color: #deb887; color: #3e2f1c; }

a.button {
    display: inline-block;
    background-color: #6a4c2d;
    color: white;
    padding: 10px 18px;
    border-radius: 10px;
    text-decoration: none;
    margin: 5px 5px 5px 0;
    font-weight: bold;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s, background-color 0.3s, box-shadow 0.3s;
}

a.button:hover {
    background-color: #51351c;
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
}

.logout-btn { position: absolute; top: 20px; right: 30px; }

.msg { padding: 10px; margin-bottom: 15px; font-weight: bold; color: green; }
</style>
</head>
<body>

<h1>Admin Dashboard</h1>
<div class="container">
    <a class="button logout-btn" href="logout.php">Logout</a>

    <h2>Users</h2>
    <a class="button" href="add_user.php">Add New User</a>

    <table>
        <tr><th>ID</th><th>Username</th><th>Mobile</th><th>Actions</th></tr>
        
        <?php while($user = $users->fetch_assoc()): ?>
        
            <tr>    
            <td><?php echo $user['id']; ?></td>
            <td><?php echo htmlspecialchars($user['username']); ?></td>
            <td><?php echo htmlspecialchars($user['mobile']); ?></td>
            <td>
                <a class="button" href="edit_user.php?id=<?php echo $user['id']; ?>">Edit</a>
                <a class="button" href="delete_user.php?id=<?php echo $user['id']; ?>" onclick="return confirm('Delete this user?')">Delete</a>
             </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>Courses</h2>
    <a class="button" href="add_course.php">Add New Course</a>
    <table>
        <tr><th>ID</th><th>Course Name</th><th>Description</th><th>Actions</th></tr>
        <?php while($course = $courses->fetch_assoc()): ?>
        <tr>
            <td><?php echo $course['id']; ?></td>
            <td><?php echo htmlspecialchars($course['course_name']); ?></td>
            <td><?php echo htmlspecialchars($course['description']); ?></td>
            <td>
                <a class="button" href="edit_course.php?id=<?php echo $course['id']; ?>">Edit</a>
                <a class="button" href="delete_course.php?id=<?php echo $course['id']; ?>" onclick="return confirm('Delete this course?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>Events</h2>
    <table>
        <tr><th>ID</th><th>User</th><th>Event Name</th><th>Date</th><th>Actions</th></tr>
        <?php while($event = $events->fetch_assoc()): ?>
        <tr>
            <td><?php echo $event['id']; ?></td>
            <td><?php echo htmlspecialchars($event['username']); ?></td>
            <td><?php echo htmlspecialchars($event['event_name']); ?></td>
            <td><?php echo htmlspecialchars($event['event_date']); ?></td>
            <td>
                <a class="button" href="edit_event.php?id=<?php echo $event['id']; ?>">Edit</a>
                <a class="button" href="delete_event.php?id=<?php echo $event['id']; ?>" onclick="return confirm('Delete this event?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>
</body>
</html>
