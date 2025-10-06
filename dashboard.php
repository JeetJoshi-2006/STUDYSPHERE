<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch user mobile
$userQuery = $conn->prepare("SELECT mobile FROM users WHERE id = ?");
$userQuery->bind_param("i", $user_id);
$userQuery->execute();
$userQuery->bind_result($mobile);
$userQuery->fetch();
$userQuery->close();

// Add event
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_name = trim($_POST["event_name"]);
    $event_date = $_POST["event_date"];

    if (!empty($event_name) && !empty($event_date)) {
        $stmt = $conn->prepare("INSERT INTO events (user_id, event_name, event_date) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $event_name, $event_date);
        $stmt->execute();
    }
}

// Retrieve events
$stmt = $conn->prepare("SELECT event_name, event_date FROM events WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - STUDYSPHERE</title>
<style>
body {
    background-image: url(bg2.png);
    font-family: Arial, sans-serif;
    margin: 0; padding: 0;
}

h2, h3 {
    color: #5e3d1f;
}

h2 {
    margin-top: 0;
}

.dashboard {
    max-width: 900px;
    margin: 30px auto;
    padding: 20px;
    background-color: #fff8ee;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

nav, .dashboard a {
    display: inline-block;
    margin-right: 15px;
    text-decoration: none;
    color: #6a4c2d;
}

nav a:hover, .dashboard a:hover {
    text-decoration: underline;
}

.logout-btn {
    display: inline-block;
    background-color: #6a4c2d;
    color: white;
    padding: 15px 25px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: bold;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s, background-color 0.3s, box-shadow 0.3s;
    float: right;
}

.logout-btn:hover {
    background-color: #51351c;
    transform: translateY(-4px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
}


.logout-btn:hover {
    background-color: #51351c;
}

form input, form button {
    padding: 10px;
    margin: 5px 0;
    border-radius: 6px;
    border: 1px solid #d8b58b;
}

form button {
    background-color: #6a4c2d;
    color: white;
    border: none;
    cursor: pointer;
}

form button:hover {
    background-color: #51351c;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

table, th, td {
    border: 1px solid #d8b58b;
}

th, td {
    padding: 10px;
    text-align: left;
    color: #333;
}

.course-btns {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.course-btns a {
    flex: 1;
    text-align: center;
    padding: 20px 0;
    background-color: #6a4c2d;
    color: white;
    border-radius: 12px;
    text-decoration: none;
    font-weight: bold;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s, background-color 0.3s;
}

.course-btns a:hover {
    background-color: #51351c;
    transform: translateY(-4px);
}
</style>
</head>
<body>

<div class="dashboard">
<h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
<p><strong>Mobile:</strong> <?php echo htmlspecialchars($mobile); ?></p>
<a class="logout-btn" href="logout.php">Logout</a>

<div class="course-btns">
    <a href="courses.php">Available Courses</a>
    <a href="mycourses.php">My Courses</a>
</div>

<h3>Add Event</h3>
<form method="POST">
    <input type="text" name="event_name" placeholder="Event Name" required>
    <input type="date" name="event_date" required>
    <button type="submit">Add Event</button>
</form>

<h3>Your Events</h3>
<?php if($result->num_rows > 0): ?>
<table>
<tr><th>Event</th><th>Date</th></tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo htmlspecialchars($row["event_name"]); ?></td>
    <td><?php echo htmlspecialchars($row["event_date"]); ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php else: ?>
<p>You have not added any events yet.</p>
<?php endif; ?>

</div>
</body>
</html>
