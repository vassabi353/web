<?php

namespace Project\Controllers;

use Core\Controller;

/**
 * Контроллер для демонстрации работы действий и маршрутов.
 */
class TestController extends Controller
{
    /**
     * Выполняет первое тестовое действие.
     *
     * @return \Core\Page
     */
    public function act1()
    {
        $this->title = 'Действие act1';

        return $this->render('test/action', [
            'message' => 'Выполнено действие act1',
        ]);
    }

    /**
     * Выполняет второе тестовое действие.
     *
     * @return \Core\Page
     */
    public function act2()
    {
        $this->title = 'Действие act2';

        return $this->render('test/action', [
            'message' => 'Выполнено действие act2',
        ]);
    }

    /**
     * Выполняет третье тестовое действие.
     *
     * @return \Core\Page
     */
    public function act3()
    {
        $this->title = 'Действие act3';

        return $this->render('test/action', [
            'message' => 'Выполнено действие act3',
        ]);
    }
}