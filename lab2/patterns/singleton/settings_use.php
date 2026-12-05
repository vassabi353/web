<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/bootstrap.php';

use Lab2\Singleton\Settings;

// Получаем единственный экземпляр класса Settings.
$settings = Settings::getInstance();

// Сохраняем значения трёх требуемых типов.
$settings->set('attempts', 5);          // integer — целое число
$settings->set('application', 'Lab 2'); // string — строка
$settings->set('debug', true);          // boolean — логическое значение

// Повторный вызов getInstance() возвращает тот же объект.
$anotherReference = Settings::getInstance();

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Singleton — Settings</title>
</head>
<body>
    <h1>Шаблон Singleton</h1>
    <p>Один и тот же объект: <strong><?= $settings === $anotherReference ? 'да' : 'нет' ?></strong></p>
    <h2>Сохранённые настройки</h2>
    <ul>
        <?php foreach ($settings->all() as $key => $value): ?>
            <li>
                <strong><?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>:</strong>
                <?= htmlspecialchars(var_export($value, true), ENT_QUOTES, 'UTF-8') ?>
                <em>(<?= htmlspecialchars(gettype($value), ENT_QUOTES, 'UTF-8') ?>)</em>
            </li>
        <?php endforeach; ?>
    </ul>
    <p><a href="../../index.html">На главную</a></p>
</body>
</html>
