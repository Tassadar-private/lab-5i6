<?php
$n = 10;

echo "<table border='1'>\n";
echo "<tr><th>x</th>";
for ($i = 1; $i <= $n; $i++) {
    echo "<th>$i</th>";
}
echo "</tr>\n";

for ($i = 1; $i <= $n; $i++) {
    echo "<tr>";
    echo "<th>$i</th>";
    for ($j = 1; $j <= $n; $j++) {
        $wynik = $i * $j;
        echo "<td>$wynik</td>";
    }
    echo "</tr>\n";
}
echo "</table>\n";
