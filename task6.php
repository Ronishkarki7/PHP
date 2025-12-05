<!DOCTYPE html>
<html>
<head>
    <title>Task 6: User Info Preview</title>
</head>
<body>
    <form method="post">
        Name: <input type="text" name="name" required><br><br>
        Age: <input type="number" name="age" required><br><br>
        Favorite Programming Language: <input type="text" name="language" required><br><br>
        <input type="submit" value="Submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars($_POST['name']);
        $age = htmlspecialchars($_POST['age']);
        $language = htmlspecialchars($_POST['language']);
        
        echo "<h3>User Info Preview</h3>";
        echo "<p>Name: $name</p>";
        echo "<p>Age: $age</p>";
        echo "<p>Favorite Language: $language</p>";
    }
    ?>
</body>
</html>