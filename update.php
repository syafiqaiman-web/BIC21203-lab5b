<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_matric = $_POST['old_matric'];
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET matric = ?, name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("ssss", $matric, $name, $role, $old_matric);

    if ($stmt->execute()) {
        header("Location: read.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];
    $stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
    <form method="POST" action="">
        <input type="hidden" name="old_matric" value="<?php echo htmlspecialchars($user['matric']); ?>">
        Matric <input type="text" name="matric" value="<?php echo htmlspecialchars($user['matric']); ?>" required><br>
        Name <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required><br>
        Access Level <input type="text" name="role" value="<?php echo htmlspecialchars($user['role']); ?>" required><br>
        <input type="submit" value="Update">
        <a href="read.php">Cancel</a>
    </form>
</body>
</html>