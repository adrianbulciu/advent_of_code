<?php

$input = file('input.txt', FILE_IGNORE_NEW_LINES);

function part1($input) {
	$result = 0;
	foreach ($input as $instr) {
		$uniqueCh = [];

		for ($i = 0; $i < strlen($instr); $i++) {
			$ch = $instr[$i];

			if ($ch != '?' && ! isset($uniqueCh[$ch])) {
				$uniqueCh[$ch] = $ch;
			}
		}

		$min = count($uniqueCh);

		if ($min <= 1) {
			$result++;
			continue;
		}

		do {
			$found = true;
			$spots = [];
			for ($i = 0; $i < strlen($instr); $i++) {
				$ch = $instr[$i];
				$spotIndex = $i % $min;

				if ($ch == '?') {
					continue;
				}

				// Add to the spots array the correspoding charactera
				$spots[$spotIndex][$ch] = 1;

				// More than one char per spot, increas min chars
				if (count($spots[$spotIndex]) > 1) {
					$min++;
					$found = false;
					break;
				}
			}

		} while (! $found);

		$result += $min;
	}

	return $result;
}

function part2($input) {
	// Make one giant string
	return part1([implode($input)]);
	
}


var_dump(part1($input));
var_dump(part2($input));

