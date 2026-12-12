<h1>
    Продукт "<?= htmlspecialchars($name) ?>"
    из категории "<?= htmlspecialchars($category) ?>"
</h1>

<p>
    Цена: <?= $price ?>$,
    количество: <?= $quantity ?>
</p>

<p>
    Стоимость (цена * количество):
    <?= $price * $quantity ?>$
</p>