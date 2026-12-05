<?php

declare(strict_types=1);

namespace Lab2\MVC;

/** Представление: преобразует коллекцию моделей в текст Markdown. */
final class MarkdownView
{
    /** @param User[] $users */
    public function render(array $users): string
    {
        $lines = [
            '# Список пользователей',
            '',
            '| ID | Имя | Email |',
            '|---:|---|---|',
        ];

        foreach ($users as $user) {
            $name = str_replace('|', '\\|', $user->getName());
            $email = str_replace('|', '\\|', $user->getEmail());
            $lines[] = sprintf('| %d | %s | %s |', $user->getId(), $name, $email);
        }

        return implode("\n", $lines) . "\n";
    }
}
