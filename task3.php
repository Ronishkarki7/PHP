<!DOCTYPE html>
<html>
<head>
    <title>Task 3: Multiplication Table</title>
</head>
<body>
    <form method="post">
        Enter a number: <input type="number" name="number" required>
        <input type="submit" value="Generate">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num = $_POST['number'];
        echo "<h3>Multiplication Table for $num</h3>";
        echo "<ul>";
        for ($i = 1; $i <= 10; $i++) {
            $result = $num * $i;
            echo "<li>$num x $i = $result</li>";
        }
        echo "</ul>";
    }
    ?>
</body>
</html>