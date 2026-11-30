<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $_POST['matric']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['matric'] = $user['matric'];
        $_SESSION['name']   = $user['name'];
        $_SESSION['role']   = $user['role'];
        header("Location: users.php");
        exit;
    }

    echo "Invalid username or password, try <a href='login.php'>login</a> again.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
</head>
<body>
    <form method="post" action="login.php">
        Matric: <input type="text" name="matric" required><br>
        Password: <input type="password" name="password" required><br>
        <input type="submit" value="Login">
    </form>
    <br><br>
    <a href="register.php">Register</a> here if you have not.
</body>
</html>