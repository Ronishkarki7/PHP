<!DOCTYPE html>
<html>
<head>
    <title>Task 1: Basic Output</title>
</head>
<body>
    <?php
    $name = "Ronish Karki";
    echo "<h1>Hello, $name</h1>";
    
    echo "<p>Today's date is: " . date("Y-m-d") . "</p>";
    
    $hour = date("H");
    
    if ($hour < 12) {
        echo "<p>Good Morning</p>";
    } elseif ($hour < 18) {
        echo "<p>Good Afternoon</p>";
    } else {
        echo "<p>Good Evening</p>";
    }
    ?>
</body>
</html>