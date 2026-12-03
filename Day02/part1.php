<?php

require '../cli_hacks.php';

$inputArray = str_split($input);

$debug($inputArray);

$map = [
    'r' => 1,
    'o' => 2,
    'y' => 3,
    'g' => 4,
    'b' => 5,
    'v' => 6,
];

$total = 0;
$currentPos = 1;

foreach ($inputArray as $char) {
    $increase = $map[$char] - $currentPos;
    while ($increase < 1) {
        $increase += 6;
    }
    $total += $increase;
    $currentPos += $increase;
}

echo "Result: " . $total;