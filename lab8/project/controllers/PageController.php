<?php

namespace Project\Controllers;

use Core\Controller;
use Project\Models\Page;

/**
 * Контроллер для отображения страниц сайта.
 */
class PageController extends Controller
{
    /**
     * Массив страниц сайта.
     *
     * @var array
     */
    private $pages;

    /**
     * Инициализирует массив страниц.
     */
    public function __construct()
    {
        $this->pages = [
            1 => [
                'title' => 'страница 1',
                'text' => 'текст страницы 1',
            ],
            2 => [
                'title' => 'страница 2',
                'text' => 'текст страницы 2',
            ],
            3 => [
                'title' => 'страница 3',
                'text' => 'текст страницы 3',
            ],
        ];
    }

    /**
     * Отображает первую тестовую страницу.
     *
     * @return \Core\Page
     */
    public function show1()
    {
        $this->title = 'Первая тестовая страница';

        return $this->render('common/message', [
            'message' => '1',
        ]);
    }

    /**
     * Отображает вторую тестовую страницу.
     *
     * @return \Core\Page
     */
    public function show2()
    {
        $this->title = 'Вторая тестовая страница';

        return $this->render('common/message', [
            'message' => '2',
        ]);
    }

    /**
     * Отображает страницу по её идентификатору.
     *
     * @param array $params Параметры маршрута.
     * @return \Core\Page
     */
    public function show($params)
    {
        $id = $params['id'];

        $this->title = 'Страница';

        if (!isset($this->pages[$id])) {
            $this->title = 'Страница не найдена';

            return $this->render('common/message', [
                'message' => 'Страница не найдена.',
            ]);
        }

        $page = $this->pages[$id];

        $this->title = $page['title'];

        return $this->render('page/show', [
            'text' => $page['text'],
        ]);
    }

    /**
     * Проверяет получение записей из базы данных через модель Page.
     *
     * @return void
     */
    public function test()
    {
        $page = new Page;

        $data = $page->getById(3);
        var_dump($data);

        $data = $page->getById(5);
        var_dump($data);

        $data = $page->getByRange(2, 5);
        var_dump($data);
    }

    /**
     * Отображает одну статью из базы данных.
     *
     * @param array $params Параметры маршрута.
     * @return \Core\Page
     */
    public function one($params)
    {
        $page = (new Page)->getArticleById($params['id']);

        if (!$page) {
            $this->title = 'Страница не найдена';

            return $this->render('common/message', [
                'message' => 'Страница не найдена.',
            ]);
        }

        $this->title = $page['title'];

        return $this->render('page/one', [
            'text' => $page['text'],
            'h1' => $this->title,
        ]);
    }

    /**
     * Отображает список всех статей из базы данных.
     *
     * @return \Core\Page
     */
    public function all()
    {
        $this->title = 'Список всех страниц';

        $pages = (new Page)->getAllArticles();

        return $this->render('page/all', [
            'pages' => $pages,
            'h1' => $this->title,
        ]);
    }
}