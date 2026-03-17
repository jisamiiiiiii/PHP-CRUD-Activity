<?php
// reject negative val
function isValidAmount($value) {
    return $value > 0;
}

// price x quantity
function calculateTotal($price, $qty) {
    return $price * $qty;
}

function redirectTo($page) {
    header("Location: $page");
    exit();
}
?>