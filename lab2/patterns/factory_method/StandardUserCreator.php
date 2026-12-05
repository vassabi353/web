<?php

declare(strict_types=1);

namespace Lab2\FactoryMethod;

/** Конкретный создатель объектов User. */
final class StandardUserCreator extends UserCreator
{
    protected function createUser(array $data): User
    {
        return new User(
            (int) $data['id'],
            (string) $data['name'],
            (string) $data['email']
        );
    }
}
