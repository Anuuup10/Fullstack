
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

    <h1>Week 2 - Advanced PHP</h1>

    <?php

    // Load functions from functions.php
    require_once "functions.php";


    // Product categories
    $categories = ["Laptops", "Phones", "Accessories", "Audio"];


    // Exercise 1: Display categories
    echo "<h4>Exercise 1: Product Categories</h4>";

    foreach ($categories as $category) {
        echo $category . "<br>";
    }


    // Exercise 2: Associative array
    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "<hr>";
    echo "<h4>Exercise 2: Single Product</h4>";

    echo "Name: " . $product["name"] . "<br>";
    echo "Price: Rs. " . $product["price"] . "<br>";
    echo "Stock: " . $product["stock"] . "<br>";


    // Product catalogue
    $products = [
        ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
        ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
        ["id" => 103, "name" => "Laptop", "category" => "Electronics", "price" => 75000, "stock" => 8],
        ["id" => 104, "name" => "Keyboard", "category" => "Accessories", "price" => 1500, "stock" => 15],
        ["id" => 105, "name" => "Headphones", "category" => "Audio", "price" => 2500, "stock" => 10]
    ];


    // Exercise 3 and 4: Display all products
    echo "<hr>";
    echo "<h4>Exercise 3 & 4: Product Catalogue</h4>";

    foreach ($products as $product) {
        echo "Product: " . $product["name"] . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "Price: Rs. " . $product["price"] . "<br>";
        echo "Stock: " . $product["stock"] . "<br>";
        echo "<br>";
    }


    // Exercise 5: Products with price greater than 500
    echo "<hr>";
    echo "<h4>Exercise 5: Products Above Rs. 500</h4>";

    $filteredProducts = array_filter($products, function($product) {
        return $product["price"] > 500;
    });

    foreach ($filteredProducts as $product) {
        echo $product["name"] . " - Rs. " . $product["price"] . "<br>";
    }


    // Exercise 6: Products with stock below 10
    echo "<hr>";
    echo "<h4>Exercise 6: Low Stock Products</h4>";

    $lowStockProducts = array_filter($products, function($product) {
        return $product["stock"] < 10;
    });

    foreach ($lowStockProducts as $product) {
        echo $product["name"] . " - Stock: " . $product["stock"] . "<br>";
    }


    // Exercise 7: Extract product names using array_map()
    echo "<hr>";
    echo "<h4>Exercise 7: Product Names</h4>";

    $productNames = array_map(function($product) {
        return $product["name"];
    }, $products);

    foreach ($productNames as $name) {
        echo $name . "<br>";
    }


    // Exercise 8: Create product display strings using array_map()
    echo "<hr>";
    echo "<h4>Exercise 8: Product Display</h4>";

    $productDisplay = array_map(function($product) {
        return $product["name"] . " - Rs. " . $product["price"];
    }, $products);

    foreach ($productDisplay as $display) {
        echo $display . "<br>";
    }


    // Exercise 9: Calculate total inventory value using array_reduce()
    echo "<hr>";
    echo "<h4>Exercise 9: Total Inventory Value</h4>";

    $totalValue = array_reduce($products, function($total, $product) {
        return $total + ($product["price"] * $product["stock"]);
    }, 0);

    echo "Total Inventory Value: Rs. " . $totalValue . "<br>";


    // Exercise 10: Count available products using array_reduce()
    echo "<hr>";
    echo "<h4>Exercise 10: Available Products</h4>";

    $availableProducts = array_reduce($products, function($count, $product) {
        if ($product["stock"] > 0) {
            return $count + 1;
        }

        return $count;
    }, 0);

    echo "Available Products: " . $availableProducts . "<br>";


    // Exercise 11: Reverse products using array_reverse()
    echo "<hr>";
    echo "<h4>Exercise 11: Reversed Products</h4>";

    $reversedProducts = array_reverse($products);

    foreach ($reversedProducts as $product) {
        echo $product["name"] . "<br>";
    }

    echo "<br>Original Product Order:<br>";

    foreach ($products as $product) {
        echo $product["name"] . "<br>";
    }


    // Exercise 12: Use formatPrice() from functions.php
    echo "<hr>";
    echo "<h4>Exercise 12: Formatted Prices</h4>";

    foreach ($products as $product) {
        echo "Product Name: " . $product["name"] . "<br>";
        echo "Price: " . formatPrice($product["price"]) . "<br>";
        echo "<br>";
    }


    // Exercise 13: Use getProductsUnderPrice() from functions.php
    echo "<hr>";
    echo "<h4>Exercise 13: Products Under Rs. 1000</h4>";

    $cheapProducts = getProductsUnderPrice($products, 1000);

    foreach ($cheapProducts as $product) {
        echo "Product Name: " . $product["name"] . "<br>";
        echo "Price: " . formatPrice($product["price"]) . "<br>";
        echo "Category: " . $product["category"] . "<br>";
        echo "<br>";
    }

    ?>

</body>
</html>
