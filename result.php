<?php

$price = $_POST['price'];
$quantity = $_POST['quantity'];

if (!is_numeric($price) || !is_numeric($quantity)) {

    echo "You must enter numbers";

} elseif ($price < 0 || $quantity < 0) {

    echo "Negative numbers are not allowed";

} else {

    $total = $price * $quantity;

    if ($total < 1000) {

        $discount = $total * 0.10;

    } else {

        $discount = $total * 0.15;

    }

    $afterDiscount = $total - $discount;

    echo "Total before discount = " . $total . "<br>";

    echo "Discount = " . $discount . "<br>";

    echo "Total after discount = " . $afterDiscount;

}

?>