<?php

namespace Project\Controllers;

use Core\Controller;

/**
 * Контроллер для выполнения операций над числами.
 */
class NumController extends Controller
{
    /**
     * Вычисляет и отображает сумму трёх чисел.
     *
     * @param array $params Параметры маршрута.
     * @return \Core\Page
     */
    public function sum($params)
    {
        $this->title = 'Сумма чисел';

        $n1 = $params['n1'];
        $n2 = $params['n2'];
        $n3 = $params['n3'];

        if (!is_numeric($n1) ||
            !is_numeric($n2) ||
            !is_numeric($n3)) {

            return $this->render('common/message', [
                'message' => 'Ошибка: необходимо передать три числа.',
            ]);
        }

        $sum = $n1 + $n2 + $n3;

        return $this->render('num/sum', [
            'n1' => $n1,
            'n2' => $n2,
            'n3' => $n3,
            'sum' => $sum,
        ]);
    }
}