<?php
/**
 * Простая автозагрузка классов проекта без обязательного Composer autoload.
 * Если зависимости Composer установлены, подключаем и их автозагрузчик.
 */

declare(strict_types=1);

$composerAutoload = __DIR__ . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'Lab2\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $map = [
        'Singleton\\Settings' => __DIR__ . '/patterns/singleton/Settings.php',
        'FactoryMethod\\Users' => __DIR__ . '/patterns/factory_method/users.php',
        'FactoryMethod\\User' => __DIR__ . '/patterns/factory_method/User.php',
        'FactoryMethod\\UserCreator' => __DIR__ . '/patterns/factory_method/UserCreator.php',
        'FactoryMethod\\StandardUserCreator' => __DIR__ . '/patterns/factory_method/StandardUserCreator.php',
        'MVC\\User' => __DIR__ . '/patterns/mvc/User.php',
        'MVC\\UserRepository' => __DIR__ . '/patterns/mvc/UserRepository.php',
        'MVC\\MarkdownView' => __DIR__ . '/patterns/mvc/MarkdownView.php',
        'MVC\\UserController' => __DIR__ . '/patterns/mvc/UserController.php',
    ];

    if (isset($map[$relativeClass]) && is_file($map[$relativeClass])) {
        require_once $map[$relativeClass];
    }
});
