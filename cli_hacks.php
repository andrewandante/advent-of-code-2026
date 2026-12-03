<?php

$options = getopt('e:d:g', ['example', 'debug', 'xample']);
$isExample = (isset($options['e']) || isset($options['example']));
$isExample2 = (isset($options['x']) || isset($options['xample']));
$isDebug = (isset($options['d']) || isset($options['debug']));
$debug = function($message) use ($isDebug) {
    if ($isDebug) {
        var_dump($message);
    }
};

$sourceFile = '/input.txt';
if ($isExample) {
    $sourceFile = '/example.txt';
} elseif ($isExample2) {
    $sourceFile = '/example2.txt';
}
$input = file_get_contents(getcwd() . $sourceFile);

