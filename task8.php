<!DOCTYPE html>
<html>
<head>
    <title>Task 8: Manual Email Check</title>
</head>
<body>
    <form method="post">
        Email: <input type="text" name="email" required>
        <input type="submit" value="Check">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST['email'];
        $isValid = true;
        $errorMsg = "";

        $atPos = strpos($email, '@');
        if ($atPos === false) {
            $isValid = false;
            $errorMsg = "Missing '@' symbol.";
        } 
        elseif ($atPos === 0) {
            $isValid = false;
            $errorMsg = "'@' cannot be the first character.";
        }
        elseif (strpos($email, '.') === false) {
            $isValid = false;
            $errorMsg = "Missing '.' symbol.";
        }

        if ($isValid) {
            echo "<p style='color:green'>Email format looks okay (basic check).</p>";
        } else {
            echo "<p style='color:red'>Email format incorrect: $errorMsg</p>";
        }
    }
    ?>
</body>
</html>