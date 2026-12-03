<?php

require '../cli_hacks.php';

$inputArray = str_split($input);

$debug($inputArray);

$counts = array_count_values($inputArray);

$debug($counts);

$map = [
    'r' => 1,
    'o' => 2,
    'y' => 3,
    'g' => 4,
    'b' => 5,
    'v' => 6,
];

$total = (6 * count($inputArray)) - (count($counts));

$debug($total);

echo "Result: " . $total;