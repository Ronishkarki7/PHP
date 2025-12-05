<!DOCTYPE html>
<html>
<head>
    <title>Task 4: Reverse String</title>
</head>
<body>
    <form method="post">
        Enter a word: <input type="text" name="word" required>
        <input type="submit" value="Reverse">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $word = $_POST['word'];
        $length = strlen($word);
        $reversed = "";
        
        for ($i = $length - 1; $i >= 0; $i--) {
            $reversed .= $word[$i];
        }
        
        echo "<p>Original: $word</p>";
        echo "<p>Reversed: $reversed</p>";
    }
    ?>
</body>
</html>