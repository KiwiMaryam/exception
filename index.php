<?php

// Определение кастомных исключений
class IntException extends Exception {}
class FloatException extends Exception {}
class StringException extends Exception {}
class BoolException extends Exception {}
class ArrayException extends Exception {}
class NullException extends Exception {}

// Функция для обработки переменной
function calculate($variable) {
    if (is_int($variable)) {
        throw new IntException("Это число (int)");
    } elseif (is_float($variable)) {
        throw new FloatException("Это число с плавающей точкой (float)");
    } elseif (is_string($variable)) {
        throw new StringException("Это строка (string)");
    } elseif (is_bool($variable)) {
        throw new BoolException("Это булево значение (bool)");
    } elseif (is_array($variable)) {
        throw new ArrayException("Это массив (array)");
    } elseif (is_null($variable)) {
        throw new NullException("Это null (null)");
    } else {
        throw new Exception("Неизвестный тип переменной");
    }
}

// Примеры вызова функции и отлова исключений
$tests = [
    42,
    3.14,
    "Hello",
    true,
    [1, 2, 3],
    null,
];

foreach ($tests as $test) {
    try {
        calculate($test);
    } catch (IntException $e) {
        echo $e->getMessage() . PHP_EOL;
    } catch (FloatException $e) {
        echo $e->getMessage() . PHP_EOL;
    } catch (StringException $e) {
        echo $e->getMessage() . PHP_EOL;
    } catch (BoolException $e) {
        echo $e->getMessage() . PHP_EOL;
    } catch (ArrayException $e) {
        echo $e->getMessage() . PHP_EOL;
    } catch (NullException $e) {
        echo $e->getMessage() . PHP_EOL;
    } catch (Exception $e) {
        echo "Ошибка: " . $e->getMessage() . PHP_EOL;
    }
}
?>