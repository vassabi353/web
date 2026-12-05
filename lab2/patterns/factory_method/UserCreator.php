<?php

declare(strict_types=1);

namespace Lab2\FactoryMethod;

/** Создатель объявляет фабричный метод и общий алгоритм создания списка. */
abstract class UserCreator
{
    /** @return User[] */
    final public function createUsers(Users $source): array
    {
        $createdUsers = [];

        foreach ($source->all() as $row) {
            $createdUsers[] = $this->createUser($row);
        }

        return $createdUsers;
    }

    /** Фабричный метод реализуется конкретным создателем. */
    abstract protected function createUser(array $data): User;
}
