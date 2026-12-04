
<?php

// Format price with commas and two decimal places
function formatPrice($price) {
    return "Rs. " . number_format($price, 2);
}


// Get products under a specified price
function getProductsUnderPrice($products, $maxPrice) {

    $filteredProducts = [];

    foreach ($products as $product) {
        if ($product["price"] < $maxPrice) {
            $filteredProducts[] = $product;
        }
    }

    return $filteredProducts;
}

?>
