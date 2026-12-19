<?php

session_start();

// Не оставляем код от предыдущего изображения при ошибке генерации.
unset($_SESSION['captcha']);
header('Cache-Control: no-store');

function captchaUnavailable(): void
{
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Изображение недоступно.');
}

if (!function_exists('imagecreatefromjpeg') ||
    !function_exists('imagettfbbox') ||
    !function_exists('imagettftext') ||
    !function_exists('imagejpeg')) {
    captchaUnavailable();
}

$image = @imagecreatefromjpeg(__DIR__ . '/noise.jpg');

if ($image === false) {
    captchaUnavailable();
}

$color = imagecolorallocate($image, 0, 0, 0);

$x = 20;
$y = 30;

$length = 5;
$step = 40;

$minSize = 18;
$maxSize = 30;

$characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

$code = '';

for ($i = 0; $i < $length; $i++) {
    $index = random_int(0, strlen($characters) - 1);

    $code .= $characters[$index];
}

$fonts = [
    __DIR__ . '/fonts/bellb.ttf',
    __DIR__ . '/fonts/georgia.ttf'
];

for ($i = 0; $i < $length; $i++) {
    $font = $fonts[random_int(0, count($fonts) - 1)];

    $size = random_int($minSize, $maxSize);
    $angle = random_int(-20, 20);

    $box = @imagettfbbox($size, $angle, $font, $code[$i]);

    if ($box === false) {
        imagedestroy($image);
        captchaUnavailable();
    }

    $minX = min($box[0], $box[2], $box[4], $box[6]);
    $maxX = max($box[0], $box[2], $box[4], $box[6]);

    $minY = min($box[1], $box[3], $box[5], $box[7]);
    $maxY = max($box[1], $box[3], $box[5], $box[7]);

    $drawX = max(0, min($x, imagesx($image) - 1 - $maxX));
    $drawX = max($drawX, -$minX);

    $drawY = max(-$minY, min($y, imagesy($image) - 1 - $maxY));

    if (@imagettftext(
        $image,
        $size,
        $angle,
        $drawX,
        $drawY,
        $color,
        $font,
        $code[$i]
    ) === false) {
        imagedestroy($image);
        captchaUnavailable();
    }

    $x += $step;
}

// Записываем код в сессию только после успешного формирования JPEG.
ob_start();
$encoded = @imagejpeg($image, null, 50);
$jpeg = ob_get_clean();
imagedestroy($image);

if (!$encoded || $jpeg === false || $jpeg === '') {
    captchaUnavailable();
}

$_SESSION['captcha'] = $code;
session_write_close();

header('Content-Type: image/jpeg');
echo $jpeg;