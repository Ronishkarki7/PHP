<!DOCTYPE html>
<html>
<head>
    <title>Task 12: JSON Reading</title>
</head>
<body>
    <h3>Product List</h3>
    <?php
    $jsonString = file_get_contents('products.json');
    $products = json_decode($jsonString, true);

    if ($products) {
        echo "<ul>";
        foreach ($products as $product) {
            echo "<li>" . $product['name'] . " - Price: " . $product['price'] . "</li>";
        }
        echo "</ul>";
    } else {
        echo "Error reading JSON file.";
    }
    ?>
</body>
</html>