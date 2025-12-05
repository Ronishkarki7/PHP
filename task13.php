<!DOCTYPE html>
<html>
<head>
    <title>Task 13: Registration Preview</title>
</head>
<body>
    <?php
    $showPreview = false;
    $errors = [];
    $name = $email = $password = "";
    $strength = "Weak";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm = $_POST['confirm_password'];

        if (empty($name)) $errors[] = "Name is required.";
        if (empty($email)) $errors[] = "Email is required.";
        if (empty($password)) $errors[] = "Password is required.";
        if ($password !== $confirm) $errors[] = "Passwords do not match.";

        if (empty($errors)) {
            $showPreview = true;
            if (strlen($password) > 8) {
                $strength = "Strong";
            }
        }
    }
    ?>

    <?php if (!$showPreview): ?>
        <form method="post">
            Name: <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>"><br><br>
            Email: <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>"><br><br>
            Password: <input type="password" name="password"><br><br>
            Confirm Password: <input type="password" name="confirm_password"><br><br>
            <input type="submit" value="Register">
        </form>
        
        <?php if (!empty($errors)): ?>
            <ul style="color:red">
                <?php foreach ($errors as $err) echo "<li>$err</li>"; ?>
            </ul>
        <?php endif; ?>

    <?php else: ?>
        <h3>Registration Preview:</h3>
        <p>Name: <?php echo htmlspecialchars($name); ?></p>
        <p>Email: <?php echo htmlspecialchars($email); ?></p>
        <p>Password Strength: <?php echo $strength; ?></p>
    <?php endif; ?>
</body>
</html>