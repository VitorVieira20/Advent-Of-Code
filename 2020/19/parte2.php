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

$rule42Pattern = resolveRule($rules, "42");
$rule31Pattern = resolveRule($rules, "31");

function resolveAll($messages, $rule42Pattern, $rule31Pattern) {
    $validMessagesCount = 0;

    foreach ($messages as $message) {
        $len = strlen($message);
        $chunkSize = strlen(matchFirst($rule42Pattern, $message));

        if ($chunkSize === 0 || $len % $chunkSize !== 0) {
            continue;
        }

        $chunks = str_split($message, $chunkSize);
        $numChunks = count($chunks);

        $count42 = 0;
        $count31 = 0;

        for ($i = 0; $i < $numChunks; $i++) {
            if (preg_match("/^$rule42Pattern$/", $chunks[$i])) {
                $count42++;
            } else {
                break;
            }
        }

        for ($j = $numChunks - 1; $j >= 0; $j--) {
            if (preg_match("/^$rule31Pattern$/", $chunks[$j])) {
                $count31++;
            } else {
                break;
            }
        }

        if ($count42 > $count31 && $count31 > 0 && $count42 + $count31 === $numChunks) {
            $validMessagesCount++;
        }
    }

    return $validMessagesCount;
}

function matchFirst($pattern, $message) {
    preg_match("/$pattern/", $message, $matches);
    return $matches[0] ?? "";
}

echo resolveAll($messages, $rule42Pattern, $rule31Pattern) . PHP_EOL;
