<?php

$input = file('./sample.txt', FILE_IGNORE_NEW_LINES);

function part1($input) {
	$squares = 0;
	$bound = count($input);
	for ($i = 0; $i < $bound; $i++) {
		$row = $input[$i];

		// Pairs found for current row
		$pairs = [];

		// Trees positions found for current row
		$trees = [];

		for ($j = 0; $j < strlen($row); $j++) {
			if ($row[$j] == '#') {
				// If we find a tree, create pairs with each other previous tree found
				foreach ($trees as $tree) {
					$pairs[] = [$tree, $j];
				}

				// Add the tree position the the found trees on this row
				$trees[] = $j;
			}
		}

		// Process this row's pairs and check if they have matching trees on the same position on the row
		// matching the distance between the pair
		foreach ($pairs as $pair) {
			$distance = $pair[1] - $pair[0];

			// First, check if the row to be checked is within bounds
			if (($i + $distance) >= $bound) {
				continue;
			}

			$match0 = $input[$i + $distance][$pair[0]];
			$match1 = $input[$i + $distance][$pair[1]];

			if ($match0 == '#' && $match1 == '#') {
				// We found a square
				$squares++;
			}
		}
	}

	return $squares;
}

var_dump(part1($input));
