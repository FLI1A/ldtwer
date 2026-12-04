<?php
require_once __DIR__ . '/functions.php';
include __DIR__ . '/header.php';
?>

<h2>Каталог</h2>

<?php
$products = array(
    array('name' => 'Мышь', 'price' => 1200, 'quantity' => 2),
    array('name' => 'Клавиатура', 'price' => 2500, 'quantity' => 3),
    array('name' => 'Коврик', 'price' => 500, 'quantity' => 4),
    array('name' => 'Наушники', 'price' => 3000, 'quantity' => 1)
);

$grandTotal = 0;

foreach ($products as $product) {
    $total = getTotal($product['price'], $product['quantity']);
    $discountTotal = getDiscountPrice($total);
    $grandTotal += $total;

    echo '<h3>' . htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') . '</h3>';
    echo '<p>Цена: ' . $product['price'] . ' руб.</p>';
    echo '<p>Количество: ' . $product['quantity'] . '</p>';
    echo '<p>Итого: ' . $total . ' руб.</p>';
    echo '<p>Со скидкой 10%: ' . $discountTotal . ' руб.</p>';
}

echo '<hr>';
echo '<p><strong>Общая стоимость каталога: ' . $grandTotal . ' руб.</strong></p>';
?>

<?php include __DIR__ . '/footer.php'; ?>