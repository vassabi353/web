<?php

$id = filter_var(
    $_GET['del'],
    FILTER_VALIDATE_INT
);

if ($id === false || $id <= 0) {
    header('Location: news.php');
    exit;
}

if ($news->deleteNews($id)) {
    header('Location: news.php');
    exit;
} else {
    $errMsg = 'Произошла ошибка при удалении новости';
}