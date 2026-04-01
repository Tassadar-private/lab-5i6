<?php
function rzutyKostka($liczbaRzutow) {
    $wyniki = [];
    for ($i = 0; $i < $liczbaRzutow; $i++) {
        $wyniki[] = rand(1, 6);
    }
    return $wyniki;
}

$n = 10;
$wyniki = rzutyKostka($n);
echo "Wyniki $n rzutów kostką: " . implode(", ", $wyniki) . "\n";
