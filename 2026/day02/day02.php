<?php

$input = trim(file_get_contents('./input.txt'));

function part1($instructions) {
	$road = ['r' => 1, 'o' => 2, 'y' => 3, 'g' => 4, 'b' => 5, 'v' => 6];
	$result = 0;
	$curr = 'r';

	for ($i = 0; $i < strlen($instructions); $i++) {
		$instruction = $instructions[$i];

		// Move 6 steps, same letter
		if ($curr == $instruction) {
			$result += 6;
		}
		// If we are at a point higher (in value) 
		else if ($road[$curr] > $road[$instruction]) {
			// Substract how much left untill end of road then add the remaining steps
			$result += 6 - $road[$curr] + $road[$instruction];
		}
		else {
			// Substract the steps untill next step
			$result += $road[$instruction] - $road[$curr];
		}

		// Set the current location the the current instruction
		$curr = $instruction;
	}

	return $result;
}

function part2($instructions) {
	$road = [
		'r' => 1, 
		'v' => 6,
		'b' => 5, 
		'g' => 4,
		'y' => 3,
		'o' => 2,
	];

	$counts = [];
	$result = '';

	// re-arrange instructions to travel as far as possible
	for ($i = 0; $i < strlen($instructions); $i++) {
		$instruction = $instructions[$i];

		if (! isset($counts[$instruction])) {
			$counts[$instruction] = 1;
		}
		else {
			$counts[$instruction]++;
		}
	}

	foreach ($road as $instruction => $steps) {
		if (isset($counts[$instruction])) {
			$result .= str_repeat($instruction, $counts[$instruction]);
		}
	}

	return $result;

}

var_dump(part1($input));
var_dump(part1(part2($input)));
