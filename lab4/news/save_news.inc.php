<?php

$title = trim($formData['title']);
$category = filter_var(
    $formData['category'],
    FILTER_VALIDATE_INT
);
$description = trim($formData['description']);
$source = trim($formData['source']);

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
