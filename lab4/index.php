<?php

require_once __DIR__ . '/NumbersSquared.php';

$obj = new NumbersSquared(3, 7);

foreach ($obj as $num => $square) {
    echo "Квадрат числа $num = $square\n";
}