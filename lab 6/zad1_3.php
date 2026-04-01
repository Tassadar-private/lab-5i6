<?php
function poleTrojkata($a, $h) {
    return 0.5 * $a * $h;
}

function poleProstokata($a, $b) {
    return $a * $b;
}

function poleTrapezu($a, $b, $h) {
    return 0.5 * ($a + $b) * $h;
}

$figura = "trojkat"; // trojkat, prostokat, trapez

switch ($figura) {
    case "trojkat":
        $a = 5;
        $h = 3;
        echo "Pole trójkąta (a=$a, h=$h): " . poleTrojkata($a, $h) . "\n";
        break;
    case "prostokat":
        $a = 4;
        $b = 6;
        echo "Pole prostokąta (a=$a, b=$b): " . poleProstokata($a, $b) . "\n";
        break;
    case "trapez":
        $a = 3;
        $b = 7;
        $h = 4;
        echo "Pole trapezu (a=$a, b=$b, h=$h): " . poleTrapezu($a, $b, $h) . "\n";
        break;
    default:
        echo "Nieznana figura!\n";
}
