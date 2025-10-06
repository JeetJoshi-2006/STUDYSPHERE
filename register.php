<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $mobile = trim($_POST["mobile"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Validate mobile number (10 digits)
    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        echo "<script>alert('Please enter a valid 10-digit mobile number.');</script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, mobile, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $mobile, $password);

        if ($stmt->execute()) {
            echo "<script>alert('Registration successful! Please login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Username or mobile already exists.');</script>";
        }
    }
} // <-- Make sure to close the PHP if block here
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - STUDYSPHERE</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
<h2>Register</h2>
<form method="POST">
    <input type="text" name="username" placeholder="Enter Username" required>
    <input type="text" name="mobile" placeholder="Enter 10-digit Mobile Number" required pattern="[0-9]{10}" maxlength="10">
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit">Register</button>
</form>
<p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
