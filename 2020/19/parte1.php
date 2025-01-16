<?php

$filePath = "19/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$rules = [];
$messages = [];

$parsingRules = true;
foreach ($lines as $line) {
    if (empty($line)) {
        $parsingRules = false;
        continue;
    }

    if ($parsingRules) {
        [$key, $rule] = explode(": ", $line);

        if ($rule === '"a"' || $rule === '"b"') {
            $rules[$key] = str_replace('"', '', $rule);
        } else {
            $rules[$key] = $rule;
        }
    } else {
        $messages[] = $line;
    }
}

function resolveRule($rules, $ruleKey) {
    $rule = $rules[$ruleKey];

    if ($rule === "a" || $rule === "b") {
        return $rule;
    }

    $parts = explode(" | ", $rule);
    $resolvedParts = [];
    foreach ($parts as $part) {
        $subRules = explode(" ", $part);
        $resolvedSubRules = array_map(fn($key) => resolveRule($rules, $key), $subRules);
        $resolvedParts[] = implode("", $resolvedSubRules);
    }

    return "(" . implode("|", $resolvedParts) . ")";
}

$rule0Pattern = resolveRule($rules, "0");

$validMessagesCount = 0;
foreach ($messages as $message) {
    if (preg_match("/^$rule0Pattern$/", $message)) {
        $validMessagesCount++;
    }
}

echo $validMessagesCount . PHP_EOL;
