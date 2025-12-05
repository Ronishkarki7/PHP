<!DOCTYPE html>
<html>
<head>
    <title>Task 2: Temperature Decision</title>
</head>
<body>
    <?php
    $temp = 20;
    
    echo "<p>Current Temperature: $temp</p>";
    
    if ($temp < 15) {
        echo "<p>Cold</p>";
    } elseif ($temp >= 15 && $temp <= 30) {
        echo "<p>Warm</p>";
    } else {
        echo "<p>Hot</p>";
    }
    ?>
</body>
</html>