<!DOCTYPE html>
<html>
<head>
    <title>Task 5: Count Vowels</title>
</head>
<body>
    <form method="post">
        Enter a sentence: <input type="text" name="sentence" required>
        <input type="submit" value="Count Vowels">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $sentence = strtolower($_POST['sentence']);
        $length = strlen($sentence);
        $vowelCount = 0;
        
        for ($i = 0; $i < $length; $i++) {
            $char = $sentence[$i];
            if ($char == 'a' || $char == 'e' || $char == 'i' || $char == 'o' || $char == 'u') {
                $vowelCount++;
            }
        }
        
        echo "<p>Sentence: " . $_POST['sentence'] . "</p>";
        echo "<p>Number of vowels: $vowelCount</p>";
    }
    ?>
</body>
</html>