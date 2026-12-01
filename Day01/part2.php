<?php

require '../cli_hacks.php';

$inputArray = array_filter(explode(PHP_EOL, $input));

$debug($inputArray);

$counts = array_count_values($inputArray);

$debug($counts);

asort($counts);

$debug($counts);

$topThree = array_slice($counts, 0, 3, true);

$debug($topThree);

$product = 1;

foreach (array_keys($topThree) as $key) {
    $debug($key);
    $product = $product * $key;
}

echo "Result: ";
echo $product;