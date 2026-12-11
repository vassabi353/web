<?php

require_once __DIR__ . '/NewsDB.class.php';

$news = new NewsDB();
$errMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/save_news.inc.php';
}

if (isset($_GET['del'])) {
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
  <form action="<?= $_SERVER['PHP_SELF']; ?>" method="post">
    Заголовок новости:<br>
    <input type="text" name="title"><br>
    Выберите категорию:<br>
    <select name="category">
      <?php
      foreach ($news as $id => $name) {
          $id = (int) $id;
          $name = htmlspecialchars($name);

          echo "<option value='$id'>$name</option>";
      }
      ?>
    </select>
    <br />
    Текст новости:<br>
    <textarea name="description" cols="50" rows="5"></textarea><br>
    Источник:<br>
    <input type="text" name="source"><br>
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