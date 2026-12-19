<?php

namespace Project\Controllers;

use Core\Controller;

/**
 * Контроллер главной страницы лабораторной работы.
 */
class HomeController extends Controller
{
    public function index()
    {
        $this->title = 'Лабораторная работа № 8';

        return $this->render('home/index', []);
    }
}