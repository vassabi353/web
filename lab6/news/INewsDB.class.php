<?php
/**
 * Определяет контракт работы с новостной лентой.
 */
interface INewsDB{
	/**
	 * Добавляет новость в таблицу msgs с текущей временной меткой.
	 *
	 * @param string $title Заголовок новости.
	 * @param int $category Идентификатор категории.
	 * @param string $description Содержание новости.
	 * @param string $source Источник новости.
	 * @return bool Результат выполнения SQL-запроса.
	 */
	function saveNews($title, $category, $description, $source);
	
    /**
     * Получает все новости вместе с названиями категорий.
     * Записи сортируются по убыванию идентификатора.
     *
     * @return array<int, array<string, mixed>>|false Массив новостей или false при ошибке запроса.
     */
    function getNews();
	
    /**
     * Удаляет новость по её идентификатору.
     *
     * @param int $id Идентификатор удаляемой новости.
     * @return bool true, если запись удалена; иначе false.
     */
    function deleteNews($id);
}
?>