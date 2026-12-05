<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/bootstrap.php';

use Lab2\FactoryMethod\StandardUserCreator;
use Lab2\FactoryMethod\Users;

$source = new Users();
$creator = new StandardUserCreator();
$users = $creator->createUsers($source);

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Factory Method — пользователи</title>
</head>
<body>
    <h1>Шаблон Factory Method</h1>
    <p>Класс <code>StandardUserCreator</code> создаёт объекты <code>User</code> через фабричный метод.</p>
    <table border="1" cellpadding="7" cellspacing="0">
        <thead><tr><th>ID</th><th>Имя</th><th>Email</th></tr></thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user->getId() ?></td>
                <td><?= htmlspecialchars($user->getName(), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($user->getEmail(), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p><a href="../../index.html">На главную</a></p>
</body>
</html>
