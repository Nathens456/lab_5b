<?php
include 'db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric   = $_POST['matric'];
    $name     = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    try {
        $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $matric, $name, $password, $role);
        $stmt->execute();
        $message = "Registration successful. <a href='login.php'>Login</a> here.";
    } catch (mysqli_sql_exception $e) {
        $message = "Registration failed. This matric may already exist.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register</title>
</head>
<body>
    <form method="post" action="register.php">
        Matric: <input type="text" name="matric" maxlength="10" required><br>
        Name: <input type="text" name="name" required><br>
        Password: <input type="password" name="password" required><br>
        Role:
        <select name="role" required>
            <option value="">Please select</option>
            <option value="student">student</option>
            <option value="lecturer">lecturer</option>
        </select><br>
        <input type="submit" value="Submit">
    </form>
    <p><?php echo $message; ?></p>
</body>
</html>