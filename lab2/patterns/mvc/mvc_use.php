<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/bootstrap.php';

use Lab2\MVC\MarkdownView;
use Lab2\MVC\UserController;
use Lab2\MVC\UserRepository;

$controller = new UserController(
    new UserRepository(),
    new MarkdownView()
);

// Задание требует вывести данные именно в формате Markdown.
header('Content-Type: text/plain; charset=UTF-8');
echo $controller->index();
