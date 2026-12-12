CREATE TABLE IF NOT EXISTS page (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    text TEXT NOT NULL
);

INSERT IGNORE INTO page (id, title, text) VALUES
(1, 'Страница 1', 'Текст страницы 1'),
(2, 'Страница 2', 'Текст страницы 2'),
(3, 'Страница 3', 'Текст страницы 3'),
(4, 'Страница 4', 'Текст страницы 4'),
(5, 'Страница 5', 'Текст страницы 5');