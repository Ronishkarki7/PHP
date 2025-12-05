<!DOCTYPE html>
<html>
<head>
    <title>Task 15: OTP Generator</title>
</head>
<body>
    <?php
    $otp = rand(100000, 999999);
    echo "<h1>Your OTP is: $otp</h1>";
    ?>
</body>
</html>