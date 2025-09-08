<?php

// Ejercicio 1: Serie Fibonacci
function generarFibonacci($n)
{
    $fibonacci = [];
    if ($n <= 0) {
        return $fibonacci;
    }

    $fibonacci[] = 0;
    if ($n > 1) {
        $fibonacci[] = 1;
    }

    for ($i = 2; $i < $n; $i++) {
        $fibonacci[] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
    }

    return $fibonacci;
}

echo "<h2>Ejercicio 1: Serie Fibonacci</h2>";
$terminos = 10;
$resultadoFibonacci = generarFibonacci($terminos);
echo "Los primeros " . $terminos . " términos de la serie Fibonacci son: " . implode(", ", $resultadoFibonacci);
echo "<hr>";


// Ejercicio 2: Números Primos
function esPrimo($numero)
{
    if ($numero <= 1) {
        return false;
    }
    for ($i = 2; $i <= sqrt($numero); $i++) {
        if ($numero % $i == 0) {
            return false;
        }
    }
    return true;
}

echo "<h2>Ejercicio 2: Números Primos</h2>";
$numeroPrueba = 17;
if (esPrimo($numeroPrueba)) {
    echo "El número " . $numeroPrueba . " es primo.";
} else {
    echo "El número " . $numeroPrueba . " no es primo.";
}
echo "<br>";
$numeroPrueba2 = 18;
if (esPrimo($numeroPrueba2)) {
    echo "El número " . $numeroPrueba2 . " es primo.";
} else {
    echo "El número " . $numeroPrueba2 . " no es primo.";
}
echo "<hr>";


// Ejercicio 3: Palíndromos
function esPalindromo($cadena)
{
    $cadenaLimpia = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $cadena));
    return $cadenaLimpia === strrev($cadenaLimpia);
}

echo "<h2>Ejercicio 3: Palíndromos</h2>";
$palabra1 = "Anita lava la tina";
$palabra2 = "Hola Mundo";

echo "'$palabra1' ¿Es un palíndromo? " . (esPalindromo($palabra1) ? "Sí" : "No") . "<br>";
echo "'$palabra2' ¿Es un palíndromo? " . (esPalindromo($palabra2) ? "Sí" : "No") . "<br>";
echo "<hr>";


// Ejercicio 4: Suma de Números Pares
function sumarPares($numeros)
{
    $suma = 0;
    foreach ($numeros as $numero) {
        if ($numero % 2 == 0) {
            $suma += $numero;
        }
    }
    return $suma;
}

echo "<h2>Ejercicio 4: Suma de Números Pares</h2>";
$arrayNumeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$sumaPares = sumarPares($arrayNumeros);
echo "El array es: [" . implode(", ", $arrayNumeros) . "]<br>";
echo "La suma de los números pares es: " . $sumaPares;
echo "<hr>";


// Ejercicio 5: Costo de llamadas telefónicas
function calcularCostoLlamada($clave, $minutos)
{
    $precios = [
        12 => 2.00,
        15 => 2.20,
        18 => 4.50,
        19 => 3.50,
        23 => 6.00,
        25 => 6.00,
        29 => 5.00
    ];

    if (!array_key_exists($clave, $precios)) {
        return "La clave de zona no es válida.";
    }

    $costoPorMinuto = $precios[$clave];
    $costoTotal = $costoPorMinuto * $minutos;

    if ($minutos < 30) {
        $costoTotal *= 0.90;
    }

    return $costoTotal;
}

echo "<h2>Ejercicio 5: Costo de llamadas telefónicas</h2>";
$claveZona = 18;
$duracionMinutos = 25;
$costoFinal = calcularCostoLlamada($claveZona, $duracionMinutos);
echo "Llamada a zona con clave $claveZona por $duracionMinutos minutos.<br>";
echo "El costo total de la llamada es: $" . number_format($costoFinal, 2);
echo "<hr>";


// Ejercicio 6: Fizz Buzz
function fizzBuzz($n)
{
    $resultado = [];
    for ($i = 1; $i <= $n; $i++) {
        if ($i % 3 == 0 && $i % 5 == 0) {
            $resultado[] = "FizzBuzz";
        } elseif ($i % 3 == 0) {
            $resultado[] = "Fizz";
        } elseif ($i % 5 == 0) {
            $resultado[] = "Buzz";
        } else {
            $resultado[] = (string) $i;
        }
    }
    return $resultado;
}

echo "<h2>Ejercicio 6: Fizz Buzz</h2>";
$nFizzBuzz = 15;
$resultadoFizzBuzz = fizzBuzz($nFizzBuzz);
echo "FizzBuzz para n = $nFizzBuzz: <br>";
echo "[\"" . implode('", "', $resultadoFizzBuzz) . "\"]";
echo "<hr>";

?>