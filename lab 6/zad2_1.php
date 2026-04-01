<?php
function pobierzElement($indeks) {
    $tablica = [];
    for ($i = 0; $i < 10; $i++) {
        $tablica[] = rand(1, 100);
    }

    echo "Tablica: " . implode(", ", $tablica) . "\n";

    if (isset($tablica[$indeks])) {
        return $tablica[$indeks];
    } else {
        return "Indeks poza zakresem!";
    }
}

$indeks = 3;
echo "Element o indeksie $indeks: " . pobierzElement($indeks) . "\n";
