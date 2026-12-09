<?php

function processInstruction(int|string $current, string $instruction): int
{
    switch (true) {
        case str_contains($instruction, '*'):
            $new = (int) $current * (int) substr($instruction, 2, 1);
            break;
        case str_contains($instruction, '/'):
            $new = floor((int) $current / (int) substr($instruction, 2, 1));
            break;
        case str_contains($instruction, '->'):
            $original = substr($instruction, 1, 1);
            $replace = substr($instruction, 4, 1);
            $new = str_replace($original, $replace, $current);
            break;
        case str_contains($instruction, 'oct'):
            $new = decoct((int) $current);
            break;
        case str_contains($instruction, 'bksp'):
            $s = (string) $current;
            $new = strlen($s) === 1 ? 0 : substr($s, 0, -1);
            break;
        default:
            $new = $current . substr($instruction, 1, 1);
    }

    if ((int) $new > 9999) {
        return (int) $current;
    }

    return (int) $new;
}

$input = explode(' ', trim(file_get_contents('./input.txt')));
$root = ['value' => 0];

$queue = [[$root]];
$found = [];

while (count($queue)) {
    $nodes = array_shift($queue);
    $nextLevel = [];

    foreach ($nodes as $node) {
        if ($node['value'] > 9999) {
            continue;
        }

        foreach ($input as $ins) {
            $newValue = processInstruction($node['value'], $ins);

            if ($newValue > 9999) {
                continue;
            }

            if (!isset($found[$newValue])) {
                $found[$newValue] = $newValue;
                $nextLevel[] = ['value' => $newValue];
            }
        }
    }

    if (count($nextLevel)) {
        $queue[] = $nextLevel;
    }
}

var_dump(array_sum($found));
