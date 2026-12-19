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


CREATE TABLE IF NOT EXISTS pages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    text TEXT NOT NULL
);

INSERT IGNORE INTO pages (id, title, text) VALUES
(1, 'Архитектура MVC', 'MVC разделяет приложение на модель, представление и контроллер.'),
(2, 'Модель', 'Модель отвечает за работу с данными приложения.'),
(3, 'Представление', 'Представление отвечает за отображение данных пользователю.'),
(4, 'Контроллер', 'Контроллер обрабатывает запросы пользователя.'),
(5, 'Маршрутизация', 'Маршрутизация определяет контроллер и действие для запрошенного URL.');


CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    description TEXT NOT NULL
);

INSERT IGNORE INTO products (id, name, price, quantity, description) VALUES
(1, 'Клавиатура', 50.00, 10, 'Механическая клавиатура'),
(2, 'Мышь', 25.00, 15, 'Оптическая компьютерная мышь'),
(3, 'Монитор', 200.00, 5, 'Монитор с диагональю 24 дюйма'),
(4, 'Наушники', 75.00, 8, 'Беспроводные наушники'),
(5, 'Веб-камера', 60.00, 12, 'Веб-камера с разрешением Full HD');