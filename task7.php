<!DOCTYPE html>
<html>
<head>
    <title>Task 7: Basic Form Validation</title>
    <style>
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <?php
    $msg = "";
    $msgClass = "";
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fullname = trim($_POST['fullname']);
        $email = trim($_POST['email']);
        
        if (empty($fullname) || empty($email)) {
            $msg = "Error: All fields are required.";
            $msgClass = "error";
        } else {
            $msg = "All good!";
            $msgClass = "success";
        }
    }
    ?>

    <form method="post">
        Full Name: <input type="text" name="fullname"><br><br>
        Email: <input type="text" name="email"><br><br>
        <input type="submit" value="Submit">
    </form>
    
    <?php if ($msg != ""): ?>
        <p class="<?php echo $msgClass; ?>"><?php echo $msg; ?></p>
    <?php endif; ?>
</body>
</html>