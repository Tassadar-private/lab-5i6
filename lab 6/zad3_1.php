<?php
$tablica = [];
for ($i = 0; $i < 10; $i++) {
    $tablica[] = rand(1, 100);
}
echo "Tablica: " . implode(", ", $tablica) . "\n";

// Wersja FOR
function maxFor($tab) {
    $max = $tab[0];
    for ($i = 1; $i < count($tab); $i++) {
        if ($tab[$i] > $max) {
            $max = $tab[$i];
        }
    }
    return $max;
}

// Wersja WHILE
function maxWhile($tab) {
    $max = $tab[0];
    $i = 1;
    while ($i < count($tab)) {
        if ($tab[$i] > $max) {
            $max = $tab[$i];
        }
        $i++;
    }
    return $max;
}

// Wersja DO WHILE
function maxDoWhile($tab) {
    $max = $tab[0];
    $i = 1;
    do {
        if ($tab[$i] > $max) {
            $max = $tab[$i];
        }
        $i++;
    } while ($i < count($tab));
    return $max;
}

// Wersja FOREACH
function maxForeach($tab) {
    $max = $tab[0];
    foreach ($tab as $wartosc) {
        if ($wartosc > $max) {
            $max = $wartosc;
        }
    }
    return $max;
}

echo "Max (for):     " . maxFor($tablica) . "\n";
echo "Max (while):   " . maxWhile($tablica) . "\n";
echo "Max (dowhile): " . maxDoWhile($tablica) . "\n";
echo "Max (foreach): " . maxForeach($tablica) . "\n";
