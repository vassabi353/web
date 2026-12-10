<?php

$items = $news->getNews();

if ($items === false) {
    $errMsg = 'Произошла ошибка при выводе новостной ленты';
    echo '<p>' . htmlspecialchars($errMsg) . '</p>';
} else {
    $count = count($items);

    echo "<p>Всего новостей: $count</p>";

    foreach ($items as $item) {
        $id = (int) $item['id'];
        
        $title = htmlspecialchars($item['title']);
        $category = htmlspecialchars($item['category']);
        $description = htmlspecialchars($item['description']);
        $source = htmlspecialchars($item['source']);
        $date = date('d.m.Y H:i:s', $item['datetime']);

        echo "<h2>$title</h2>";
        echo "<p>Категория: $category</p>";
        echo "<p>Дата публикации: $date</p>";
        echo "<p>$description</p>";

        if (filter_var($item['source'], FILTER_VALIDATE_URL) &&
            in_array(
                parse_url($item['source'], PHP_URL_SCHEME),
                ['http', 'https'],
                true
            )
        ) {
            echo "<p>Источник: <a href='$source'>$source</a></p>";
        } else {
            echo "<p>Источник: $source</p>";
        }

        echo "<p><a href='news.php?del=$id'>Удалить новость</a></p>";
        echo '<hr>';
    }
}