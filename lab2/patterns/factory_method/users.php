<?php

declare(strict_types=1);

namespace Lab2\FactoryMethod;

/**
 * Источник исходных данных пользователей.
 * Свойство $users содержит массив записей, как требуется в задании.
 */
final class Users
{
    /** @var array<int, array{id: int, name: string, email: string}> */
    public array $users = [
        ['id' => 1, 'name' => 'Иван Иванов', 'email' => 'ivan@example.com'],
        ['id' => 2, 'name' => 'Пётр Петров', 'email' => 'petr@example.com'],
        ['id' => 3, 'name' => 'Анна Смирнова', 'email' => 'anna@example.com'],
    ];

    /** @return array<int, array{id: int, name: string, email: string}> */
    public function all(): array
    {
        return $this->users;
    }
}
