<?php
session_start();
include 'db.php';

// Only admin can access
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION["user_id"];

// Check if admin
$stmt = $conn->prepare("SELECT is_admin FROM users WHERE id=?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$stmt->bind_result($is_admin);
$stmt->fetch();
$stmt->close();

if ($is_admin != 1) {
    die("Access denied. Admins only.");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $mobile = trim($_POST['mobile']);
    $password = trim($_POST['password']);

    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $error = "Mobile number must be 10 digits.";
    } elseif (empty($username) || empty($password)) {
        $error = "Username and password cannot be empty.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, mobile, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $mobile, $hashed_password);

        if ($stmt->execute()) {
            header("Location: admin_dashboard.php?msg=" . urlencode("User added successfully."));
            exit();
        } else {
            $error = "Error adding user. Username or mobile may already exist.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add User - STUDYSPHERE</title>
<style>
body { font-family: Arial, sans-serif; background-color: #fdf6e3; margin:0; padding:0; }
.container { max-width: 500px; margin: 50px auto; padding: 20px; background-color: #fff8ee; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
h1 { text-align:center; color:#5e3d1f; }
input, button { width:100%; padding:10px; margin:8px 0; border-radius:6px; border:1px solid #d8b58b; }
button { background-color:#6a4c2d; color:white; font-weight:bold; border:none; cursor:pointer; }
button:hover { background-color:#51351c; }
.error { color:red; font-weight:bold; margin-bottom:10px; }
a.button {
    display: inline-block;
    background-color: #6a4c2d;
    color: white;
    padding: 10px 18px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: background-color 0.3s;
}

a.button:hover {
    background-color: #51351c;
}

</style>
</head>
<body>
<div class="container">
<h1>Add New User</h1>
<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="text" name="mobile" placeholder="10-digit Mobile" required pattern="[0-9]{10}" maxlength="10">
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Add User</button>
</form>
<p style="text-align:center;"><a href="admin_dashboard.php">Back to Dashboard</a></p>
</div>
</body>
</html>
