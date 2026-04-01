<?php
function czyPierwsza($liczba) {
    $iteracje = 0;

    if ($liczba <= 1) {
        echo "Liczba iteracji: $iteracje\n";
        return false;
    }
    if ($liczba <= 3) {
        echo "Liczba iteracji: $iteracje\n";
        return true;
    }
    if ($liczba % 2 == 0 || $liczba % 3 == 0) {
        $iteracje++;
        echo "Liczba iteracji: $iteracje\n";
        return false;
    }

    $i = 5;
    while ($i * $i <= $liczba) {
        $iteracje++;
        if ($liczba % $i == 0 || $liczba % ($i + 2) == 0) {
            echo "Liczba iteracji: $iteracje\n";
            return false;
        }
        $i += 6;
    }

    echo "Liczba iteracji: $iteracje\n";
    return true;
}

$testowe = [2, 7, 15, 23, 97, 100, 541];
foreach ($testowe as $n) {
    $wynik = czyPierwsza($n) ? "TAK" : "NIE";
    echo "$n - pierwsza: $wynik\n\n";
}
