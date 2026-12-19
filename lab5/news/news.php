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
      <?php
      foreach ($news as $id => $name) {
          $id = (int) $id;
          $name = htmlspecialchars($name);

          $selected = $formData['category'] === (string) $id ? ' selected' : '';
          echo "<option value='$id'$selected>$name</option>";
      }
      ?>
    </select>
    <br />
    Текст новости:<br>
    <textarea name="description" cols="50" rows="5"><?= htmlspecialchars($formData['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></textarea><br>
    Источник:<br>
    <input type="text" name="source" value="<?= htmlspecialchars($formData['source'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><br>
    <br>
    <input type="submit" value="Добавить!">
  </form>

  <hr>
  <h2>RSS-лента (XML)</h2>
  <?php
  $rssPath = __DIR__ . '/' . NewsDB::RSS_NAME;
  $rssXml = is_readable($rssPath) ? @file_get_contents($rssPath) : false;

  if ($rssXml !== false && $rssXml !== ''):
  ?>
    <p><a href="rss.xml" target="_blank" rel="noopener">Открыть XML-файл</a></p>
    <details>
      <summary>Посмотреть содержимое XML</summary>
      <pre style="white-space: pre-wrap; overflow-wrap: anywhere;"><?= htmlspecialchars($rssXml, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></pre>
    </details>
  <?php else: ?>
    <p>RSS-файл пока недоступен. Добавьте новость для его создания.</p>
  <?php endif; ?>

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