<?php

declare(strict_types=1);

namespace Lab2\MVC;

/** Модельный слой: предоставляет контроллеру данные пользователей. */
final class UserRepository
{
    /** @var array<int, array{id: int, name: string, email: string}> */
    private array $rows;

    public function __construct()
    {
        $this->rows = [
            ['id' => 1, 'name' => 'Иван Иванов', 'email' => 'ivan@example.com'],
            ['id' => 2, 'name' => 'Пётр Петров', 'email' => 'petr@example.com'],
            ['id' => 3, 'name' => 'Анна Смирнова', 'email' => 'anna@example.com'],
        ];
    }

    /** @return User[] */
    public function findAll(): array
    {
        $users = [];
        foreach ($this->rows as $row) {
            $users[] = new User($row['id'], $row['name'], $row['email']);
        }
        return $users;
    }
}
