<?php
$a = 1;
$b = 50;
$c = 5;

echo "Liczby z przedziału $a - $b, podzielne przez $c:\n";

for ($i = $a; $i <= $b; $i++) {
    if ($i % $c == 0) {
        echo "$i ";
    }
}
echo "\n";
