<!DOCTYPE html>
<html>
<head>
    <title>Task 11: Array Search</title>
</head>
<body>
    <?php
    $users = [
        ["email" => "ashish@gmail.com"],
        ["email" => "prajwan@gmail.com"],
        ["email" => "ganesh@gmail.com"]
    ];

    $newEmail = "ashish@gmail.com"; 
    
    echo "<p>Checking email: $newEmail</p>";

    $exists = false;
    foreach ($users as $user) {
        if ($user['email'] === $newEmail) {
            $exists = true;
            break;
        }
    }

    if ($exists) {
        echo "<p>Email already exists</p>";
    } else {
        echo "<p>Email available</p>";
    }
    ?>
</body>
</html>