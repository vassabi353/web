<h1>Каталог продуктов</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Описание</th>
            <th>Ссылка</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product['id'] ?></td>

                <td>
                    <?= htmlspecialchars($product['name']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($product['price']) ?>$
                </td>

                <td><?= $product['quantity'] ?></td>

                <td>
                    <?= htmlspecialchars($product['description']) ?>
                </td>

                <td>
                    <a href="<?= BASE_PATH ?>/index.php/product/db/<?= $product['id'] ?>/">
                        Подробнее
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>