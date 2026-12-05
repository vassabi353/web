<?php

declare(strict_types=1);

namespace Lab2\MVC;

/** Контроллер связывает модель (репозиторий) и представление. */
final class UserController
{
    public function __construct(
        private UserRepository $repository,
        private MarkdownView $view
    ) {
    }

    public function index(): string
    {
        $users = $this->repository->findAll();
        return $this->view->render($users);
    }
}
