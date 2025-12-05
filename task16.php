<!DOCTYPE html>
<html>
<head>
    <title>Task 16: Simple Login</title>
</head>
<body>
    <form method="post">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        if ($username === "admin" && $password === "1234@admin") {
            echo "<h3>Welcome Admin</h3>";
        } else {
            echo "<h3 style='color:red'>Invalid credentials</h3>";
        }
    }
    ?>
</body>
</html>