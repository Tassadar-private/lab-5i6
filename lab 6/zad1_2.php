<?php
function poleKola($promien) {
    return M_PI * $promien * $promien;
}

$r = 5;
echo "Pole koła o promieniu $r wynosi: " . round(poleKola($r), 2) . "\n";
