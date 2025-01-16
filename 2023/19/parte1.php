<?php

$filePath = '19/input.txt';
$input = file_get_contents($filePath);

list($workflowBlock, $ratingsBlock) = explode("\n\n", $input);

$workflows = [];

foreach (explode("\n", $workflowBlock) as $line) {
    $line = trim($line);
    
    if ($line === "") continue; // Ignora linhas em branco
    
    list($name, $rulesStr) = explode("{", rtrim($line, "}"));
    
    $rules = explode(",", $rulesStr);
    $fallback = array_pop($rules);
    
    $workflowRules = [];
    foreach ($rules as $rule) {
        list($condition, $target) = explode(":", $rule);
        $key = $condition[0];
        $cmp = $condition[1];
        $n = (int)substr($condition, 2);
        
        $workflowRules[] = [$key, $cmp, $n, $target];
    }
    
    $workflows[$name] = [$workflowRules, $fallback];
}

function accept($item, $name = "in") {
    global $workflows;
    
    if ($name === "R") {
        return false;
    }

    if ($name === "A") {
        return true;
    }

    list($rules, $fallback) = $workflows[$name];
    
    foreach ($rules as $rule) {
        list($key, $cmp, $n, $target) = $rule;
        
        if (($cmp === ">" && $item[$key] > $n) || ($cmp === "<" && $item[$key] < $n)) {
            return accept($item, $target);
        }
    }
    
    return accept($item, $fallback);
}

$total = 0;
foreach (explode("\n", $ratingsBlock) as $line) {
    $line = trim($line);
    
    if ($line === "") continue;
    
    $item = [];
    foreach (explode(",", trim($line, "{}")) as $segment) {
        list($ch, $n) = explode("=", $segment);
        $item[$ch] = (int)$n;
    }
    
    if (accept($item)) {
        $total += array_sum($item);
    }
}

echo $total . PHP_EOL;
