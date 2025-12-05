<!DOCTYPE html>
<html>
<head>
    <title>Task 9: Password Validator</title>
</head>
<body>
    <form method="post">
        Password: <input type="text" name="password" required>
        <input type="submit" value="Validate">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $password = $_POST['password'];
        $errors = [];

        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters long.";
        }
        
        $hasNumber = false;
        for ($i = 0; $i < strlen($password); $i++) {
            if (is_numeric($password[$i])) {
                $hasNumber = true;
                break;
            }
        }
        if (!$hasNumber) {
            $errors[] = "Password must include at least one number.";
        }

        $hasSpecial = false;
        if (preg_match('/[\W_]/', $password)) {
             $hasSpecial = true;
        }
        
        if (!$hasSpecial) {
            $errors[] = "Password must include at least one special character.";
        }

        if (empty($errors)) {
            echo "<p style='color:green'>Password is valid!</p>";
        } else {
            echo "<ul style='color:red'>";
            foreach ($errors as $err) {
                echo "<li>$err</li>";
            }
            echo "</ul>";
        }
    }
    ?>
</body>
</html>