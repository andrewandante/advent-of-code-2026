<?php

$options = getopt('e:d', ['example', 'debug']);
$isExample = (isset($options['e']) || isset($options['example']));
$isDebug = (isset($options['d']) || isset($options['debug']));
$debug = function($message) use ($isDebug) {
    if ($isDebug) {
        var_dump($message);
    }
};

$sourceFile = $isExample ? '/example.txt' : '/input.txt';
$input = file_get_contents(getcwd() . $sourceFile);

