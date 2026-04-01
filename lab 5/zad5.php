<?php
$a = 1;
$b = 50;
$c = 5;

echo "Liczby z przedziału $a - $b, podzielne przez $c (while):\n";

$i = $a;
while ($i <= $b) {
    if ($i % $c == 0) {
        echo "$i ";
    }
    $i++;
}
echo "\n";
