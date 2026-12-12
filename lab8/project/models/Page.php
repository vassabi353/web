<?php

namespace Project\Models;

use Core\Model;

/**
 * Модель для получения страниц из базы данных.
 */
class Page extends Model
{
    /**
     * Получает страницу по идентификатору.
     *
     * @param int $id Идентификатор страницы.
     * @return array|null
     */
    public function getById($id)
    {
        $id = (int) $id;

        return $this->findOne(
            "SELECT * FROM page WHERE id=$id"
        );
    }

    /**
     * Получает страницы из заданного диапазона идентификаторов.
     *
     * @param int $from Начальный идентификатор.
     * @param int $to Конечный идентификатор.
     * @return array
     */
    public function getByRange($from, $to)
    {
        $from = (int) $from;
        $to = (int) $to;

        return $this->findMany(
            "SELECT * FROM page
             WHERE id >= $from AND id <= $to
             ORDER BY id"
        );
    }

    /**
     * Получает идентификаторы и заголовки всех страниц.
     *
     * @return array
     */
    public function getAll()
    {
        return $this->findMany(
            "SELECT id, title FROM page"
        );
    }
}