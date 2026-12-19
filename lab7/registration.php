<?php
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['captcha'])) {
        $message = 'Изображение не было загружено. Проверьте настройки браузера.';
    } else {
        $answer = $_POST['answer'] ?? '';
        $answer = is_string($answer) ? strtoupper(trim($answer)) : '';

        if ($answer === $_SESSION['captcha']) {
            $message = 'Проверка пройдена успешно!';
        } else {
            $message = 'Введённые символы не совпадают с изображением!';
        }
    }
}

// Новый запрос страницы требует нового проверочного изображения.
unset($_SESSION['captcha']);
session_write_close();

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
      <img id="captcha-image" alt="Проверочный код" hidden>
      <p id="captcha-unavailable" role="status">Изображение недоступно.</p>
    </div>
    <div id="captcha-controls" hidden>
      <div>
        <label for="captcha-answer">Введите строку</label>
        <input id="captcha-answer" type="text" name="answer" size="6" required disabled>
      </div>
      <input id="captcha-submit" type="submit" value="Подтвердить" disabled>
    </div>
  </form>
  <?php
  if ($message !== '') {
      echo '<p>' . htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
  }
  ?>

  <script>
    const image = document.getElementById('captcha-image');
    const unavailable = document.getElementById('captcha-unavailable');
    const controls = document.getElementById('captcha-controls');
    const answer = document.getElementById('captcha-answer');
    const submit = document.getElementById('captcha-submit');

    function setCaptchaAvailable(available) {
      image.hidden = !available;
      unavailable.hidden = available;
      controls.hidden = !available;
      answer.disabled = !available;
      submit.disabled = !available;

      if (!available) {
        answer.value = '';
      }
    }

    // Поля доступны только после успешной загрузки и декодирования изображения.
    image.addEventListener('load', function () {
      setCaptchaAvailable(image.naturalWidth > 0);
    });

    image.addEventListener('error', function () {
      setCaptchaAvailable(false);
    });

    // Обработчики устанавливаются до начала загрузки.
    setCaptchaAvailable(false);
    image.src = 'noise-picture.php';
  </script>
</body>

</html>
