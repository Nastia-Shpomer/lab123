<?php
function calcElement($i, $j) {
    // (sin^3(i) – cos(j))^3 + 7.4 * lg(|(i – 5)/(j + 3)| + 1)
    $first = pow(pow(sin($i), 3) - cos($j), 3);

    $second = 0;
    if ($j + 3 != 0) {
        $second = 7.4 * log10(abs(($i - 5) / ($j + 3)) + 1);
    }

    return $first + $second;
}

function buildMatrix($n, $m) {
    $A = [];
    for ($i = 1; $i <= $n; $i++) {
        for ($j = 1; $j <= $m; $j++) {
            $A[$i][$j] = calcElement($i, $j);
        }
    }
    return $A;
}
function columnWithMinAbsSum($A) {
    $n = count($A);
    $m = count($A[1]);
    $minSum = PHP_FLOAT_MAX;
    $minCol = 1;

    for ($j = 1; $j <= $m; $j++) {
        $sum = 0;
        for ($i = 1; $i <= $n; $i++) {
            $sum += abs($A[$i][$j]);
        }

        if ($sum < $minSum) {
            $minSum = $sum;
            $minCol = $j;
        }
    }
    return $minCol;
}

function sumSquaresOfNegatives($vector) {
    $sum = 0;
    foreach ($vector as $v) {
        if ($v < 0) {
            $sum += $v * $v;
        }
    }
    return $sum;
}
?>
