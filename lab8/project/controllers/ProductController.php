<?php

namespace Project\Controllers;

use Core\Controller;
use Project\Models\Product;

/**
 * Контроллер для получения и отображения данных продуктов.
 */
class ProductController extends Controller
{
    /**
     * Массив продуктов.
     *
     * @var array
     */
    private $products;

    /**
     * Инициализирует массив продуктов.
     */
    public function __construct()
    {
        $this->products = [
            1 => [
                'name'     => 'product1',
                'price'    => 100,
                'quantity' => 5,
                'category' => 'category1',
            ],
            2 => [
                'name'     => 'product2',
                'price'    => 200,
                'quantity' => 6,
                'category' => 'category2',
            ],
            3 => [
                'name'     => 'product3',
                'price'    => 300,
                'quantity' => 7,
                'category' => 'category2',
            ],
            4 => [
                'name'     => 'product4',
                'price'    => 400,
                'quantity' => 8,
                'category' => 'category3',
            ],
            5 => [
                'name'     => 'product5',
                'price'    => 500,
                'quantity' => 9,
                'category' => 'category3',
            ],
        ];
    }

    /**
     * Отображает информацию о продукте по его идентификатору.
     *
     * @param array $params Параметры маршрута.
     * @return \Core\Page
     */
    public function show($params)
    {
        $n = $params['n'];

        $this->title = 'Информация о продукте';

        if (!isset($this->products[$n])) {
            return $this->render('common/message', [
                'message' => 'Продукт не найден.',
            ]);
        }

        $product = $this->products[$n];

        $this->title = 'Продукт ' . $product['name'];

        return $this->render('product/show', $product);
    }

    /**
     * Отображает список всех продуктов.
     *
     * @return \Core\Page
     */
    public function all()
    {
        $this->title = 'Все продукты';

        return $this->render('product/all', [
            'products' => $this->products,
        ]);
    }

    /**
     * Отображает один продукт из базы данных.
     *
     * @param array $params Параметры маршрута.
     * @return \Core\Page
     */
    public function one($params)
    {
        $product = (new Product)->getById($params['id']);

        if (!$product) {
            $this->title = 'Продукт не найден';

            return $this->render('common/message', [
                'message' => 'Продукт не найден.',
            ]);
        }

        $this->title = $product['name'];

        return $this->render('product/one', [
            'product' => $product,
        ]);
    }

    /**
     * Отображает каталог продуктов из базы данных.
     *
     * @return \Core\Page
     */
    public function catalog()
    {
        $this->title = 'Каталог продуктов';

        $products = (new Product)->getAll();

        return $this->render('product/catalog', [
            'products' => $products,
        ]);
    }
}