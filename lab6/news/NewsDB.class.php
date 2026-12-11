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
    const RSS_LINK = 'http://f1338351.xsph.ru/lab6/news/news.php';

    /**
     * Соединение с базой данных через PDO.
     *
     * @var PDO|null
     */
    private $_db;
    /**
     * @var array<int, string> Категории: идентификатор => название.
     */
    private array $items = [];

    /**
     * Предоставляет классам-наследникам доступ
     * к соединению с базой данных.
     *
     * @return PDO Соединение с базой данных.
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
     * Получает категории новостей из базы данных
     * и сохраняет их в массиве items.
     *
     * @return void
     */
    private function getCategories(): void
    {
        $sql = "SELECT id, name FROM category";

        $result = $this->_db->query($sql);

        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $this->items[$row['id']] = $row['name'];
        }
    }

    /**
     * Подключает базу данных через PDO.
     * При отсутствии файла базы данных или его нулевом размере
     * создаёт и заполняет таблицы в рамках транзакции.
     */
    public function __construct()
    {
        $dbPath = __DIR__ . '/' . self::DB_NAME;

        $dbExists = file_exists($dbPath) &&
            filesize($dbPath) > 0;

        try {
            $this->_db = new PDO('sqlite:' . $dbPath);

            $this->_db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            if (!$dbExists) {
                $this->_db->beginTransaction();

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

                $this->_db->commit();
            }

            $this->getCategories();

        } catch (PDOException $e) {
            $this->logDbError($e);

            if ($this->_db instanceof PDO &&
                $this->_db->inTransaction()) {
                $this->_db->rollBack();
            }

            exit('Невозможно создать или открыть базу данных');
        }
    }

    /**
     * Освобождает соединение с базой данных.
     */
    public function __destruct()
    {
        $this->_db = null;
    }

    /**
     * Добавляет новость в базу данных и обновляет RSS-ленту.
     *
     * @param string $title Заголовок новости.
     * @param int $category Идентификатор категории.
     * @param string $description Содержание новости.
     * @param string $source Источник новости.
     *
     * @return bool Результат добавления новости.
     */
    public function saveNews($title, $category, $description, $source)
    {
        $dt = time();

        try {
            $title = $this->_db->quote($title);
            $description = $this->_db->quote($description);
            $source = $this->_db->quote($source);

            $category = (int) $category;

            if (
                $title === false ||
                $description === false ||
                $source === false
            ) {
                return false;
            }

            $sql = "INSERT INTO msgs
                    (title, category, description, source, datetime)
                    VALUES
                    ($title, $category, $description, $source, $dt)";

            if ($this->_db->exec($sql) === false) {
                return false;
            }

            $this->createRss();

            return true;

        } catch (PDOException $e) {
            $this->logDbError($e);
            return false;
        }
    }

    /**
     * Получает все новости из базы данных
     * в порядке убывания идентификатора.
     *
     * @return array|false Массив новостей или false при ошибке.
     */
    public function getNews()
    {
        $sql = "SELECT msgs.id as id, title,
                    category.name as category,
                    description, source, datetime
                FROM msgs, category
                WHERE category.id = msgs.category
                ORDER BY msgs.id DESC";

        try {
            $result = $this->_db->query($sql);

            $items = [];

            while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                $items[] = $row;
            }

            return $items;

        } catch (PDOException $e) {
            $this->logDbError($e);
            return false;
        }
    }

    /**
     * Удаляет новость по идентификатору
     * и обновляет RSS-ленту.
     *
     * @param int $id Идентификатор новости.
     *
     * @return bool Результат удаления новости.
     */
    public function deleteNews($id)
    {
        $id = (int) $id;

        $sql = "DELETE FROM msgs WHERE id = $id";

        try {
            $result = $this->_db->exec($sql);

            if ($result === false || $result === 0) {
                return false;
            }

            $this->createRss();

            return true;

        } catch (PDOException $e) {
            $this->logDbError($e);
            return false;
        }
    }

    /**
     * Записывает информацию об ошибке PDO в журнал.
     *
     * @param PDOException $e Возникшее исключение.
     *
     * @return void
     */
    private function logDbError(PDOException $e): void
    {
        error_log($e->getMessage());

        if ($this->_db instanceof PDO) {
            error_log(
                'SQLSTATE: ' . $this->_db->errorCode()
            );

            error_log(
                print_r($this->_db->errorInfo(), true)
            );
        }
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