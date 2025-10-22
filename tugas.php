<?php
echo "<h4>Deret A</h4>";
$a = [4];
$selisih = 2;
for ($i = 1; $i < 7; $i++) {
    $a[$i] = $a[$i-1] + $selisih;
    $selisih++;
}
foreach ($a as $nilai) {
    echo "$nilai ";
}

echo "<h4>Deret B</h4>";
$b = [];
for ($i = 2; $i <= 5; $i++) {
    $b[] = $i;
    $b[] = $i;
}
foreach ($b as $nilai) {
    echo "$nilai ";
}

echo "<h4>Deret C</h4>";
$c = [];
$ganjil = 1;
$genap = 9;
for ($i = 1; $i <= 4; $i++) {
    $c[] = $ganjil++;
    $c[] = $genap++;
}
foreach ($c as $nilai) {
    echo "$nilai ";
}
?>
