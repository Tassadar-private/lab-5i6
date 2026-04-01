<?php
$rok = 2024;
$miesiac = 2;

$przestepny = ($rok % 4 == 0 && $rok % 100 != 0) || ($rok % 400 == 0);

switch ($miesiac) {
    case 1: case 3: case 5: case 7: case 8: case 10: case 12:
        $dni = 31;
        break;
    case 4: case 6: case 9: case 11:
        $dni = 30;
        break;
    case 2:
        $dni = $przestepny ? 29 : 28;
        break;
    default:
        echo "Nieprawidłowy numer miesiąca!\n";
        exit;
}

echo "Miesiąc $miesiac w roku $rok ma $dni dni.\n";
