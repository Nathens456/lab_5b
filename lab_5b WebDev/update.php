<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $_POST['name'], $_POST['role'], $_POST['matric']);
    $stmt->execute();
    header("Location: users.php");
    exit;
}

$matric = $_GET['matric'] ?? '';
$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) {
    die("User not found. <a href='users.php'>Back</a>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
</head>
<body>
    <h1>Update User</h1>
    <form method="post" action="update.php">
        Matric <input type="text" name="matric" value="<?php echo htmlspecialchars($user['matric']); ?>" readonly><br>
        Name <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br>
        Access Level <input type="text" name="role" value="<?php echo htmlspecialchars($user['role']); ?>" required><br>
        <input type="submit" value="Update">
        <a href="users.php">Cancel</a>
    </form>
</body>
</html>