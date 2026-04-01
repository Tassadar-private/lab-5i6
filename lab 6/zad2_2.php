<?php
function jakaNarodowosc($kraj) {
    $narodowosc = [
        "Polska" => "Polak",
        "Niemcy" => "Niemiec",
        "Francja" => "Francuz",
        "Anglia" => "Anglik",
        "Hiszpania" => "Hiszpan",
        "Włochy" => "Włoch",
        "Czechy" => "Czech",
        "Japonia" => "Japończyk",
        "USA" => "Amerykanin",
        "Rosja" => "Rosjanin"
    ];

    if (isset($narodowosc[$kraj])) {
        return $narodowosc[$kraj];
    } else {
        return "Nie znam narodowości dla kraju: $kraj";
    }
}

$kraj = "Polska";
echo "Kraj: $kraj -> Narodowość: " . jakaNarodowosc($kraj) . "\n";

$kraj = "Francja";
echo "Kraj: $kraj -> Narodowość: " . jakaNarodowosc($kraj) . "\n";

$kraj = "Brazylia";
echo "Kraj: $kraj -> Narodowość: " . jakaNarodowosc($kraj) . "\n";
