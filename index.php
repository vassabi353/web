<?php
declare(strict_types=1);

/**
 * Главная страница сайта: автоматически находит каталоги lab1, lab2, ...
 * и выводит список ссылок на лабораторные работы.
 */

/**
 * Возвращает список каталогов лабораторных работ (lab1, lab2, ...).
 *
 * @return string[] Имена каталогов в естественном порядке
 */
function findLabs(): array
{
    $labs = [];

    foreach (glob(__DIR__ . '/lab*', GLOB_ONLYDIR) ?: [] as $path) {
        $name = basename($path);

        if (preg_match('/^lab\d+$/i', $name) === 1) {
            $labs[] = $name;
        }
    }

    natsort($labs);

    return array_values($labs);
}

/**
 * Ищет в каталоге лабораторной главный файл для открытия.
 *
 * @param string $lab Имя каталога лабораторной
 * @return string|null Имя файла или null, если ничего не найдено
 */
function findEntryPoint(string $lab): ?string
{
    $files = ['index.php', 'index.html', 'users.php', 'news.php', 'news/news.php', 'registration.php'];
    if ($lab === 'lab3') {
        array_unshift($files, 'news/news.php');
    }

    foreach ($files as $file) {
        if (is_file(__DIR__ . '/' . $lab . '/' . $file)) {
            return $file;
        }
    }

    return null;
}

/**
 * Экранирует строку для безопасного вывода в HTML.
 *
 * @param string $value Исходная строка
 * @return string
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$labs = findLabs();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторные работы</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            max-width: 640px;
            margin: 40px auto;
            padding: 0 16px;
            line-height: 1.5;
        }
        ul { list-style: none; padding: 0; }
        li {
            margin: 8px 0;
            padding: 12px 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        a { text-decoration: none; }
        a:hover { text-decoration: underline; }
        .extra { font-size: 0.9em; margin-left: 12px; }
        .extra { display: inline-block; }
        .unavailable { color: #777; }
    </style>
</head>
<body>
    <h1>Лабораторные работы</h1>

    <?php if ($labs === []): ?>
        <p>Лабораторные работы пока не добавлены.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($labs as $lab): ?>
                <?php $entry = findEntryPoint($lab); ?>
                <li>
                    <?php if ($entry !== null): ?>
                        <a href="<?= e($lab . '/' . $entry) ?>">Лабораторная работа <?= e(substr($lab, 3)) ?></a>
                    <?php else: ?>
                        <span class="unavailable">Лабораторная работа <?= e(substr($lab, 3)) ?> — главная страница не найдена</span>
                    <?php endif; ?>

                    <?php if ($entry !== 'news/news.php' && is_file(__DIR__ . '/' . $lab . '/news/news.php')): ?>
                        <a class="extra" href="<?= e($lab . '/news/news.php') ?>">новостное приложение</a>
                    <?php endif; ?>

                    <?php
                    $diagrams = [
                        $lab . '.svg' => 'диаграмма классов',
                        'diagrams/numbers_squared.svg' => 'диаграмма NumbersSquared',
                        'news/diagrams/news.svg' => 'диаграмма новостного приложения',
                    ];
                    foreach ($diagrams as $file => $label):
                        if (is_file(__DIR__ . '/' . $lab . '/' . $file)):
                    ?>
                        <a class="extra" href="<?= e($lab . '/' . $file) ?>"><?= e($label) ?></a>
                    <?php endif; endforeach; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
