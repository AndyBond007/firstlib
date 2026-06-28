<?php

namespace Firstlib;

/**
 * Класс примера для тестовго пакета
 * @author Бондаренко Андрей 79160937104@yandex.ru
 */
class ExampleClass
{
    public function __construct() {}

    /**
     * Вычисление суммы двух целых чисел
     * 
     * @param int $a Число A 
     * @param int $b Число B
     * 
     * @return int Результат суммирования
     */
    public function makeSum(int $a, int $b): int
    {
        return $a + $b;
    }
}
