<?php
$a = 5;
$b = 3;
$c = 4;

$values = [$a, $b, $c];
sort($values);

$x = $values[0];
$y = $values[1];
$z = $values[2];

if ($x * $x + $y * $y == $z * $z) {
    echo "Liczby $a, $b, $c spełniają twierdzenie Pitagorasa.\n";
} else {
    echo "Liczby $a, $b, $c NIE spełniają twierdzenia Pitagorasa.\n";
}
