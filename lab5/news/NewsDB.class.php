<?php

require_once __DIR__ . '/INewsDB.class.php';

/**
 * Управляет новостной лентой в базе данных SQLite.
 * Предоставляет итератор категорий.
 * Формирует RSS-ленту после добавления и удаления новостей.
 */
class NewsDB implements INewsDB, IteratorAggregate
{
    /**
     * @var string Имя файла базы данных SQLite.
     */
    const DB_NAME = 'news.db';
    /**
     * @var string Имя формируемого RSS-файла.
     */
    const RSS_NAME = 'rss.xml';
    /**
     * @var string Заголовок RSS-канала.
     */
    const RSS_TITLE = 'Последние новости';
    /**
     * @var string Абсолютный адрес новостной ленты.
     */
    const RSS_LINK = 'http://f1338351.xsph.ru/lab5/news/news.php';

    /**
     * @var SQLite3 Подключение к базе данных.
     */
    private $_db;
    /**
     * @var array<int, string> Категории: идентификатор => название.
     */
    private array $items = [];

    /**
     * Возвращает объект подключения к базе данных для класса и его наследников.
     *
     * @return SQLite3 Объект подключения.
     */
    protected function getDb()
    {
        return $this->_db;
    }

    /**
     * Формирует RSS 2.0 из всех новостей с помощью DOMDocument.
     * Сохраняет XML в файл RSS_NAME; содержание новости помещает в CDATA.
     * При ошибке получения новостей завершает работу без записи файла.
     *
     * @return void
     */
    private function createRss(): void
    {
        $dom = new DOMDocument('1.0', 'UTF-8');

        $dom->formatOutput = true;
        $dom->preserveWhiteSpace = false;

        $rss = $dom->createElement('rss');
        $dom->appendChild($rss);

        $version = $dom->createAttribute('version');
        $version->value = '2.0';
        $rss->appendChild($version);

        $channel = $dom->createElement('channel');
        $rss->appendChild($channel);

        $title = $dom->createElement('title');
        $title->appendChild(
            $dom->createTextNode(self::RSS_TITLE)
        );
        $channel->appendChild($title);

        $link = $dom->createElement('link');
        $link->appendChild(
            $dom->createTextNode(self::RSS_LINK)
        );
        $channel->appendChild($link);

        $description = $dom->createElement('description');
        $description->appendChild(
            $dom->createTextNode('Новостная лента')
        );
        $channel->appendChild($description);

        $items = $this->getNews();

        if ($items === false) {
            return;
        }

        foreach ($items as $item) {
            $newsItem = $dom->createElement('item');

            $title = $dom->createElement('title');
            $title->appendChild(
                $dom->createTextNode($item['title'])
            );
            $newsItem->appendChild($title);

            $link = $dom->createElement('link');
            $link->appendChild(
                $dom->createTextNode($item['source'])
            );
            $newsItem->appendChild($link);

            $description = $dom->createElement('description');
            $description->appendChild(
                $dom->createCDATASection($item['description'])
            );
            $newsItem->appendChild($description);

            $pubDate = $dom->createElement('pubDate');
            $pubDate->appendChild(
                $dom->createTextNode(
                    date(DATE_RSS, $item['datetime'])
                )
            );
            $newsItem->appendChild($pubDate);

            $category = $dom->createElement('category');
            $category->appendChild(
                $dom->createTextNode($item['category'])
            );
            $newsItem->appendChild($category);

            $channel->appendChild($newsItem);
        } 

        $dom->save(__DIR__ . '/' . self::RSS_NAME);
    }

    /**
     * Загружает категории из таблицы category в массив items.
     * Ключом служит идентификатор категории, значением — её название.
     *
     * @return void
     */
    private function getCategories(): void
    {
        $sql = "SELECT id, name FROM category";

        $result = $this->_db->query($sql);

        if ($result === false) {
            return;
        }

        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $this->items[$row['id']] = $row['name'];
        }
    }

    /**
     * Открывает базу данных и при отсутствии файла создаёт таблицы и начальные категории.
     * Загружает категории для последующей итерации и при необходимости создаёт RSS.
     */
    public function __construct()
    {
        $dbPath = __DIR__ . '/' . self::DB_NAME;
        $dbExists = file_exists($dbPath);

        $this->_db = new SQLite3($dbPath);

        if (!$dbExists) {
            $sql = "CREATE TABLE msgs(
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT,
                category INTEGER,
                description TEXT,
                source TEXT,
                datetime INTEGER
            )";

            $this->_db->exec($sql);

            $sql = "CREATE TABLE category(
                id INTEGER,
                name TEXT
            )";

            $this->_db->exec($sql);

            $sql = "INSERT INTO category(id, name)
                SELECT 1 as id, 'Политика' as name
                UNION SELECT 2 as id, 'Культура' as name
                UNION SELECT 3 as id, 'Спорт' as name";

            $this->_db->exec($sql);
        }

        $this->getCategories();

        if (!is_file(__DIR__ . '/' . self::RSS_NAME)) {
            $this->createRss();
        }
    }

    /**
     * Закрывает соединение с базой данных при уничтожении объекта.
     */
    public function __destruct()
    {
        $this->_db->close();
    }

    /**
     * Добавляет новость в таблицу msgs с текущей временной меткой.
     * После успешной вставки обновляет RSS-ленту.
     *
     * @param string $title Заголовок новости.
     * @param int $category Идентификатор категории.
     * @param string $description Содержание новости.
     * @param string $source Источник новости.
     * @return bool Результат выполнения SQL-запроса.
     */
    public function saveNews($title, $category, $description, $source)
    {
        $dt = time();

        $sql = "INSERT INTO msgs
        (title, category, description, source, datetime)
        VALUES
        (:title, :category, :description, :source, :datetime)";

        $stmt = $this->_db->prepare($sql);

        if ($stmt === false) {
            return false;
        }

        $stmt->bindValue(':title', $title, SQLITE3_TEXT);
        $stmt->bindValue(':category', $category, SQLITE3_INTEGER);
        $stmt->bindValue(':description', $description, SQLITE3_TEXT);
        $stmt->bindValue(':source', $source, SQLITE3_TEXT);
        $stmt->bindValue(':datetime', $dt, SQLITE3_INTEGER);

        if ($stmt->execute() === false) {
            return false;
        }

        $this->createRss();

        return true;
    }

    /**
     * Получает все новости вместе с названиями категорий.
     * Записи сортируются по убыванию идентификатора.
     *
     * @return array<int, array<string, mixed>>|false Массив новостей или false при ошибке запроса.
     */
    public function getNews()
    {
        $sql = "SELECT msgs.id as id, title,
               category.name as category,
               description, source, datetime
        FROM msgs, category
        WHERE category.id = msgs.category
        ORDER BY msgs.id DESC";

        $result = $this->_db->query($sql);

        if ($result === false) {
            return false;
        }

        $items = [];

        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $items[] = $row;
        }

        return $items;
    }

    /**
     * Удаляет новость по её идентификатору.
     * После успешного удаления обновляет RSS-ленту.
     *
     * @param int $id Идентификатор удаляемой новости.
     * @return bool true, если запись удалена; иначе false.
     */
    public function deleteNews($id)
    {
        $sql = "DELETE FROM msgs WHERE id = :id";

        $stmt = $this->_db->prepare($sql);

        if ($stmt === false) {
            return false;
        }

        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);

        if ($stmt->execute() === false) {
            return false;
        }

        if ($this->_db->changes() <= 0) {
            return false;
        }

        $this->createRss();

        return true;
    }

    /**
     * Создаёт итератор для массива категорий.
     *
     * @return ArrayIterator<int, string> Итератор идентификаторов и названий категорий.
     */
    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->items);
    }
}