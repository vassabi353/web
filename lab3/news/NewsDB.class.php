<?php

require_once __DIR__ . '/INewsDB.class.php';

class NewsDB implements INewsDB
{
    const DB_NAME = 'news.db';

    private $_db;

    protected function getDb()
    {
        return $this->_db;
    }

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
    }

    public function __destruct()
    {
        $this->_db->close();
    }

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

        return $stmt->execute() !== false;
    }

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

        return $this->_db->changes() > 0;
    }
}