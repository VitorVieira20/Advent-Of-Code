<?php

function countArrangements($cfg, $nums) {
    if ($cfg === "") {
        return empty($nums) ? 1 : 0;
    }

    if (empty($nums)) {
        return strpos($cfg, "#") === false ? 1 : 0;
    }

    $result = 0;

    if ($cfg[0] === '.' || $cfg[0] === '?') {
        $result += countArrangements(substr($cfg, 1), $nums);
    }

    if ($cfg[0] === '#' || $cfg[0] === '?') {
        if ($nums[0] <= strlen($cfg) && strpos(substr($cfg, 0, $nums[0]), '.') === false && 
            (strlen($cfg) == $nums[0] || $cfg[$nums[0]] !== "#")) {
            $result += countArrangements(substr($cfg, $nums[0] + 1), array_slice($nums, 1));
        }
    }

    return $result;
}

$total = 0;
$input = file("12/input.txt", FILE_IGNORE_NEW_LINES);

foreach ($input as $line) {
    list($cfg, $numsStr) = explode(" ", trim($line));
    $nums = array_map('intval', explode(",", $numsStr));
    $total += countArrangements($cfg, $nums);
}

echo $total . PHP_EOL;
