<?php 
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  if (!isset($_SESSION['captcha'])) {
    $message = 'Изображение не было загружено. Проверьте настройки браузера.';
  } else {
      $answer = trim($_POST['answer'] ?? '');

      $answer = strtoupper($answer);

      if ($answer === $_SESSION['captcha']) {
          $message = 'Проверка пройдена успешно!';
      } else {
          $message = 'Введённые символы не совпадают с изображением!';
      }
    }

  unset($_SESSION['captcha']);

}

?>
<!DOCTYPE HTML>
<html>

<head>
  <meta charset="utf-8">
  <title>Регистрация</title>
</head>

<body>
  <h1>Регистрация</h1>
  <form action="" method="post">
    <div>
      <img src="noise-picture.php">
    </div>
    <div>
      <label>Введите строку</label>
      <input type="text" name="answer" size="6">
    </div>
    <input type="submit" value="Подтвердить">
  </form>
  <?php
  if ($message !== '') {
      echo '<p>' . htmlspecialchars($message) . '</p>';
  }
  ?>
</body>

</html>