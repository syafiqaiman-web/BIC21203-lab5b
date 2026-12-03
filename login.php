<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <form method="POST" action="authenticate.php">
        Matric: <input type="text" name="matric" required><br>
        Password: <input type="password" name="password" required><br>
        <input type="submit" value="Login">
    </form>
    <br>
    <p><a href="register.php">Register</a> here if you have not.</p>
</body>
</html>