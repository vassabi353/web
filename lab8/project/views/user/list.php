<h1><?= htmlspecialchars($heading) ?></h1>

<?php foreach ($users as $id => $user): ?>

    <p>ID: <?= $id ?></p>

    <p>Имя: <?= htmlspecialchars($user['name']) ?></p>

    <p>Возраст: <?= htmlspecialchars($user['age']) ?></p>

    <p>Зарплата: <?= $user['salary'] ?></p>

    <hr>

<?php endforeach; ?>