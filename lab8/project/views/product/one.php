<h1><?= htmlspecialchars($product['name']) ?></h1>

<p>
    Цена:
    <?= htmlspecialchars($product['price']) ?>$
</p>

<p>
    Количество:
    <?= $product['quantity'] ?>
</p>

<p>
    Описание:
    <?= htmlspecialchars($product['description']) ?>
</p>

<p>
    Общая стоимость:
    <?= number_format(
        $product['price'] * $product['quantity'],
        2,
        '.',
        ''
    ) ?>$
</p>

<p>
    <a href="<?= BASE_PATH ?>/index.php/products/">
        Вернуться к каталогу
    </a>
</p>