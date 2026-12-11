<?php

$title = trim($_POST['title'] ?? '');
$category = filter_var(
    $_POST['category'] ?? '',
    FILTER_VALIDATE_INT
);
$description = trim($_POST['description'] ?? '');
$source = trim($_POST['source'] ?? '');

if (
    $title === '' ||
    $description === '' ||
    $source === '' ||
    !in_array($category, [1, 2, 3], true)
) {
    $errMsg = 'Заполните все поля формы!';
} else {
    if ($news->saveNews($title, $category, $description, $source)) {
        header('Location: news.php');
        exit;
    } else {
        $errMsg = 'Произошла ошибка при добавлении новости';
    }
}
