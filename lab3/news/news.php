<?php

require_once __DIR__ . '/NewsDB.class.php';

$news = new NewsDB();
$errMsg = '';
$formData = [
    'title' => '',
    'category' => '1',
    'description' => '',
    'source' => '',
];

// Сохраняем исходные значения для повторного отображения при ошибке.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $key => $default) {
        $value = $_POST[$key] ?? '';
        $formData[$key] = is_string($value) ? $value : '';
    }

    require __DIR__ . '/save_news.inc.php';
} elseif (isset($_GET['del'])) {
    require __DIR__ . '/delete_news.inc.php';
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Новостная лента</title>
	<meta charset="utf-8">
</head>
<body>
  <h1>Последние новости</h1>
  <?php
  if ($errMsg !== '') {
      echo '<p>' . htmlspecialchars($errMsg) . '</p>';
  }
  ?>
  <form action="news.php" method="post">
    Заголовок новости:<br>
    <input type="text" name="title" value="<?= htmlspecialchars($formData['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><br>
    Выберите категорию:<br>
    <select name="category">
      <option value="1"<?= $formData['category'] === '1' ? ' selected' : '' ?>>Политика</option>
      <option value="2"<?= $formData['category'] === '2' ? ' selected' : '' ?>>Культура</option>
      <option value="3"<?= $formData['category'] === '3' ? ' selected' : '' ?>>Спорт</option>
    </select>
    <br />
    Текст новости:<br>
    <textarea name="description" cols="50" rows="5"><?= htmlspecialchars($formData['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></textarea><br>
    Источник:<br>
    <input type="text" name="source" value="<?= htmlspecialchars($formData['source'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><br>
    <br>
    <input type="submit" value="Добавить!">
  </form>

  <?php
    require __DIR__ . '/get_news.inc.php';
  ?>

  <hr>
  <h2>Диаграмма классов</h2>

  <img src="diagrams/news.svg"
      alt="UML-диаграмма классов"
      style="max-width: 100%; height: auto;">
  
</body>
</html>