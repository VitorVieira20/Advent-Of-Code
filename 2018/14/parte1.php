<?php

$input = 633601;

$recipes = [3, 7];

$elves = [0, 1];

while (count($recipes) < $input + 10) {
    $score1 = $recipes[$elves[0]];
    $score2 = $recipes[$elves[1]];

    $sum = $score1 + $score2;

    if ($sum >= 10) {
        $sum1 = 1;
        $sum2 = $sum % 10;
        $recipes[] = $sum1;
        $recipes[] = $sum2;
    } else {
        $recipes[] = $sum;
    }

    $elves[0] = ($elves[0] + $score1 + 1) % count($recipes);
    $elves[1] = ($elves[1] + $score2 + 1) % count($recipes);
}

$result = array_slice($recipes, $input, 10);
echo implode('', $result) . PHP_EOL;