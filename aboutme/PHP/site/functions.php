<?php
function getTotal($price, $quantity) {
    return $price * $quantity;
}

function getDiscountPrice($total) {
    return $total * 0.9;
}

function greet($name) {
    return "Привет, " . $name . "!";
}

function rectangleArea($width, $height) {
    return $width * $height;
}
?>