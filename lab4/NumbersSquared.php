<?php

/**
 * Итератор квадратов целых чисел заданного диапазона.
 * Вычисляет значения по мере обхода без хранения всей последовательности.
 */
class NumbersSquared implements Iterator
{
    /**
     * @var int Первое число диапазона.
     */
    private int $start;
    /**
     * @var int Последнее число диапазона.
     */
    private int $end;
    /**
     * @var int Текущее число диапазона; устанавливается методом rewind().
     */
    private int $current;

    /**
     * Сохраняет границы диапазона.
     *
     * @param int $start Первое число.
     * @param int $end Последнее число.
     */
    public function __construct(int $start, int $end)
    {
        $this->start = $start;
        $this->end = $end;
    }

    /**
     * Устанавливает текущее число равным началу диапазона.
     *
     * @return void
     */
    public function rewind(): void
    {
        $this->current = $this->start;
    }

    /**
     * Проверяет, не вышло ли текущее число за конец диапазона.
     *
     * @return bool true, если текущий элемент допустим.
     */
    public function valid(): bool
    {
        return $this->current <= $this->end;
    }

    /**
     * Увеличивает текущее число на единицу.
     *
     * @return void
     */
    public function next(): void
    {
        $this->current++;
    }

    /**
     * Возвращает исходное текущее число как ключ итерации.
     *
     * @return int Ключ элемента.
     */
    public function key(): int
    {
        return $this->current;
    }

    /**
     * Вычисляет квадрат текущего числа без создания массива.
     *
     * @return int|float Квадрат числа.
     */
    public function current(): int|float
    {
        return $this->current ** 2;
    }
}