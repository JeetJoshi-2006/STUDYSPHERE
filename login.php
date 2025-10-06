<?php
session_start();
include 'db.php';

if (isset($_SESSION["user_id"])) {
    // Redirect if already logged in
    if ($_SESSION["is_admin"] == 1) {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Fetch user info
    $stmt = $conn->prepare("SELECT id, username, password, is_admin FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verify hashed password
        if (password_verify($password, $row['password'])) {
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["username"] = $row["username"];
            $_SESSION["is_admin"] = $row["is_admin"];

            // Redirect based on role
            if ($row["is_admin"] == 1) {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - STUDYSPHERE</title>
<style>
body { font-family: Arial; background-color: #fdf6e3; margin: 0; padding: 0; }
.form-container {
    max-width: 400px;
    margin: 50px auto;
    padding: 30px;
    background-color: #fff8ee;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.form-container h2 {
    text-align: center;
    color: #5e3d1f;
    margin-bottom: 20px;
}
.form-container input, .form-container button {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 6px;
    border: 1px solid #d8b58b;
}
.form-container button {
    background-color: #6a4c2d;
    color: white;
    border: none;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s;
}
.form-container button:hover {
    background-color: #51351c;
}
.error {
    color: red;
    font-weight: bold;
    margin-bottom: 12px;
    text-align: center;
}
p {
    text-align: center;
    margin-top: 12px;
}
</style>
</head>
<body>
<div class="form-container">
<h2>Login</h2>
<?php if($error) echo "<div class='error'>$error</div>"; ?>
<form method="POST">
    <input type="text" name="username" placeholder="Enter Username" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
