<?php

$filePath = "19/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$molecule = array_pop($lines);
preg_match_all('/[A-Z][a-z]*/', $molecule, $matches);
$molecules = $matches[0];

$replacements = [];

foreach ($lines as $line) {
    [$from, $to] = explode(" => ", $line);
    $replacements[$from][] = $to;
}

$combinations = [];

foreach($replacements as $from => $to) {
    for ($i = 0; $i < count($to); $i++) {
        foreach ($molecules as $index => $molecule) {
            $newMolecules = $molecules;
            if ($molecule == $from) {
                $newMolecules[$index] = $to[$i];
                $string = implode("", $newMolecules);
                $combinations[$string] = true;
            }
        }
    }
}

echo count($combinations) . PHP_EOL;