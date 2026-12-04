<?php
require_once __DIR__ . '/functions.php';
include __DIR__ . '/header.php';
?>

<h2>Главная страница</h2>
<p>Я изучаю функции и подключение PHP-файлов.</p>
<p><?php echo greet('Максим'); ?></p>
<p>Площадь 8 x 5: <?php echo rectangleArea(8, 5); ?></p>

<h3>Проверка функций</h3>
<?php
echo 'Всего: ' . getTotal(1500, 3) . ' руб.<br>';
echo 'Со скидкой: ' . getDiscountPrice(4500) . ' руб.<br>';
?>

<h3>Карточка товара</h3>
<?php
$product = array(
    'name' => 'Клавиатура',
    'category' => 'Аксессуары',
    'price' => 2500,
    'quantity' => 4
);

echo 'Название: ' . $product['name'] . '<br>';
echo 'Категория: ' . $product['category'] . '<br>';
echo 'Цена: ' . $product['price'] . ' руб.<br>';
echo 'Количество: ' . $product['quantity'] . '<br>';
echo 'Итого: ' . getTotal($product['price'], $product['quantity']) . ' руб.<br><br>';

$secondProduct = array(
    'name' => 'Монитор',
    'category' => 'Дисплеи',
    'price' => 15000,
    'quantity' => 2
);

echo 'Название: ' . $secondProduct['name'] . '<br>';
echo 'Категория: ' . $secondProduct['category'] . '<br>';
echo 'Цена: ' . $secondProduct['price'] . ' руб.<br>';
echo 'Количество: ' . $secondProduct['quantity'] . '<br>';
echo 'Итого: ' . getTotal($secondProduct['price'], $secondProduct['quantity']) . ' руб.<br>';
?>

<?php include __DIR__ . '/footer.php'; ?>
