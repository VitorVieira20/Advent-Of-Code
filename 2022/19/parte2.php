<?php

function dfs($bp, $maxspend, $cache, $time, $bots, $amt) {
    if ($time === 0) {
        return $amt[3];
    }

    $key = implode(',', array_merge([$time], $bots, $amt));
    if (isset($cache[$key])) {
        return $cache[$key];
    }

    $maxval = $amt[3] + $bots[3] * $time;

    foreach ($bp as $btype => $recipe) {
        if ($btype !== 3 && $bots[$btype] >= $maxspend[$btype]) {
            continue;
        }

        $wait = 0;
        foreach ($recipe as $req) {
            [$ramt, $rtype] = $req;
            if ($bots[$rtype] === 0) {
                continue 2;
            }
            $wait = max($wait, ceil(max(0, $ramt - $amt[$rtype]) / $bots[$rtype]));
        }

        $remtime = $time - $wait - 1;
        if ($remtime <= 0) {
            continue;
        }

        $bots_ = $bots;
        $amt_ = array_map(
            fn($x, $y) => $x + $y * ($wait + 1),
            $amt,
            $bots
        );

        foreach ($recipe as $req) {
            [$ramt, $rtype] = $req;
            $amt_[$rtype] -= $ramt;
        }

        $bots_[$btype]++;
        for ($i = 0; $i < 3; $i++) {
            $amt_[$i] = min($amt_[$i], $maxspend[$i] * $remtime);
        }

        $maxval = max($maxval, dfs($bp, $maxspend, $cache, $remtime, $bots_, $amt_));
    }

    $cache[$key] = $maxval;
    return $maxval;
}

$total = 0;

$filePath = "19/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($lines as $i => $line) {
    $bp = [];
    $maxspend = [0, 0, 0];

    $sections = explode('. ', explode(': ', $line)[1]);

    foreach ($sections as $section) {
        $recipe = [];
        preg_match_all('/(\d+) (\w+)/', $section, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $x = (int)$match[1];
            $y = array_search($match[2], ['ore', 'clay', 'obsidian']);
            $recipe[] = [$x, $y];
            $maxspend[$y] = max($maxspend[$y], $x);
        }

        $bp[] = $recipe;
    }

    $v = dfs($bp, $maxspend, $cache = [], 32, [1, 0, 0, 0], [0, 0, 0, 0]);
    $total += ($i + 1) * $v;
}

echo $total . PHP_EOL;
