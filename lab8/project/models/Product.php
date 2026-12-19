<?php

namespace Project\Models;

use Core\Model;

/**
 * Модель для получения продуктов из базы данных.
 */
class Product extends Model
{
    /**
     * Получает продукт по его идентификатору.
     *
     * @param int $id Идентификатор продукта.
     * @return array|null
     */
    public function getById($id)
    {
        $id = (int) $id;

        return $this->findOne(
            "SELECT * FROM products WHERE id=$id"
        );
    }

    /**
     * Получает список всех продуктов.
     *
     * @return array
     */
    public function getAll()
    {
        return $this->findMany(
            "SELECT * FROM products ORDER BY id"
        );
    }
}