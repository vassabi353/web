<?php

declare(strict_types=1);

namespace Lab2\Singleton;

/**
 * Singleton: в пределах одного PHP-запроса существует один экземпляр Settings.
 */
final class Settings
{
    private static ?Settings $instance = null;

    /** @var array<string, int|float|string|bool|null> */
    private array $values = [];

    private function __construct()
    {
    }

    private function __clone()
    {
    }

    public function __wakeup(): void
    {
        throw new \LogicException('Нельзя восстановить Singleton из сериализованного объекта.');
    }

    public static function getInstance(): Settings
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function set(string $key, int|float|string|bool|null $value): void
    {
        $this->values[$key] = $value;
    }

    public function get(string $key): int|float|string|bool|null
    {
        if (!array_key_exists($key, $this->values)) {
            throw new \InvalidArgumentException("Параметр '{$key}' не найден.");
        }

        return $this->values[$key];
    }

    /** @return array<string, int|float|string|bool|null> */
    public function all(): array
    {
        return $this->values;
    }
}
