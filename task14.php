<!DOCTYPE html>
<html>
<head>
    <title>Task 14: Array to JSON</title>
</head>
<body>
    <?php
    $data = [
        "username" => "student123",
        "role" => "learner",
        "active" => true
    ];

    $jsonString = json_encode($data);
    
    echo "<h3>JSON Output:</h3>";
    echo $jsonString;
    ?>
</body>
</html>