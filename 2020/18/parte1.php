<?php

$filePath = "18/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$totalSum = 0;

foreach ($lines as $line) {
    $tree = parseExpression($line);
    $result = evaluateTree($tree);
    $totalSum += $result;
}

echo $totalSum . PHP_EOL;


function parseExpression($expression)
{
    $tokens = tokenize($expression);
    return buildTree($tokens);
}

function tokenize($expression)
{
    $pattern = '/(\d+|\+|\*|\(|\))/'; 
    preg_match_all($pattern, $expression, $matches);
    return $matches[0];
}

function buildTree(&$tokens)
{
    $tree = [];
    while (!empty($tokens)) {
        $token = array_shift($tokens);

        if ($token === '(') {
            $tree[] = buildTree($tokens);
        } elseif ($token === ')') {
            break;
        } else {
            $tree[] = is_numeric($token) ? (int)$token : $token;
        }
    }
    return $tree;
}

function evaluateTree($tree)
{
    $result = null;
    $operator = null;

    foreach ($tree as $node) {
        if (is_array($node)) {
            $value = evaluateTree($node);
        } elseif (is_numeric($node)) {
            $value = $node;
        } else {
            $operator = $node;
            continue;
        }

        if ($result === null) {
            $result = $value;
        } elseif ($operator === '+') {
            $result += $value;
        } elseif ($operator === '*') {
            $result *= $value;
        }
    }

    return $result;
}
