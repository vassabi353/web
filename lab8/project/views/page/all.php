<h1><?= htmlspecialchars($h1) ?></h1>

<div id="content">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Ссылка</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($pages as $page): ?>
                <tr>
                    <td><?= $page['id'] ?></td>

                    <td>
                        <?= htmlspecialchars($page['title']) ?>
                    </td>

                    <td>
                        <a href="<?= BASE_PATH ?>/index.php/page/<?= $page['id'] ?>/">
                            Ссылка на страницу
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>