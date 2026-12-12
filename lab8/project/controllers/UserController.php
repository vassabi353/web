<?php

namespace Project\Controllers;

use Core\Controller;

/**
 * Контроллер для получения и отображения данных пользователей.
 */
class UserController extends Controller
{
    /**
     * Массив пользователей.
     *
     * @var array
     */
    private $users;

    /**
     * Инициализирует массив пользователей.
     */
    public function __construct()
    {
        $this->users = [
            1 => ['name' => 'user1', 'age' => '23', 'salary' => 1000],
            2 => ['name' => 'user2', 'age' => '24', 'salary' => 2000],
            3 => ['name' => 'user3', 'age' => '25', 'salary' => 3000],
            4 => ['name' => 'user4', 'age' => '26', 'salary' => 4000],
            5 => ['name' => 'user5', 'age' => '27', 'salary' => 5000]
        ];
    }

    /**
     * Отображает информацию о пользователе.
     *
     * @param array $params Параметры маршрута.
     * @return \Core\Page
     */
    public function show($params)
    {
        $id = $params['id'];

        $this->title = 'Информация о пользователе';

        if (!isset($this->users[$id])) {
            return $this->render('common/message', [
                'message' => 'Пользователь не найден.',
            ]);
        }

        $this->title = 'Пользователь ' . $id;

        return $this->render('user/show', $this->users[$id]);
    }

    /**
     * Отображает отдельную характеристику пользователя.
     *
     * @param array $params Параметры маршрута.
     * @return \Core\Page
     */
    public function info($params)
    {
        $id = $params['id'];
        $key = $params['key'];

        $this->title = 'Характеристика пользователя';

        if (!isset($this->users[$id])) {
            return $this->render('common/message', [
                'message' => 'Пользователь не найден.',
            ]);
        }

        if (!isset($this->users[$id][$key])) {
            return $this->render('common/message', [
                'message' => 'Характеристика не найдена.',
            ]);
        }

        return $this->render('user/info', [
            'key' => $key,
            'value' => $this->users[$id][$key],
        ]);
    }

    /**
     * Отображает список всех пользователей.
     *
     * @return \Core\Page
     */
    public function all()
    {
        $this->title = 'Все пользователи';

        return $this->render('user/list', [
            'heading' => 'Все пользователи',
            'users' => $this->users,
        ]);
    }

    /**
     * Отображает N первых пользователей.
     *
     * @param array $params Параметры маршрута.
     * @return \Core\Page
     */
    public function first($params)
    {
        $this->title = 'Первые пользователи';

        $n = filter_var(
            $params['n'],
            FILTER_VALIDATE_INT
        );

        if ($n === false || $n < 1) {
            return $this->render('common/message', [
                'message' => 'Необходимо указать положительное целое число.',
            ]);
        }

        $users = array_slice($this->users, 0, $n, true);

        $this->title = 'Первые ' . $n . ' пользователей';

        return $this->render('user/list', [
            'heading' => $this->title,
            'users' => $users,
        ]);
    }
}