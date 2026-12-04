<?php

$input = file('./input.txt', FILE_IGNORE_NEW_LINES);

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

function part2($input) {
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


		// End of part1 code
		// Start of part2 code
		
		// Checking each tree found on the current row for their pair on the following rows
		foreach ($trees as $tree) {
			for ($k = $i + 1; $k < $bound; $k++) {
				for ($r = $tree + 1; $r < strlen($row); $r++) {
					if ($input[$k][$r] == '#') {
						// Check if the corresponing other 2 trees are at the appropriate positions
						
						// Checking position of 3rd pair
						
						// Next position column is the current column position minus how many rows we've advanced
						$nextPositionColumn = $r - ($k - $i);

						// Next position row is the 2nd pair row + (2nd pair column - 1st pair column)
						$nextPositionRow = $k + ($r - $tree);

						// Check that the next positions are positive due to working with strings, negative
						// indexes would go to the end of the string
						if ($nextPositionColumn < 0 || $nextPositionRow < 0) {
							continue;
						}
							

						if (isset($input[$nextPositionRow][$nextPositionColumn]) && 
							$input[$nextPositionRow][$nextPositionColumn] == '#') {

							// Last position column is the 3rd position column - 
							$lastPositionColumn = $nextPositionColumn - ($r - $tree);

							// Last position row is the 3rd position row - how many rows we have traveled
							$lastPositionRow = $nextPositionRow - ($k - $i);

							// Check that the next positions are positive due to working with strings, negative
							// indexes would go to the end of the string
							if ($lastPositionRow < 0 || $lastPositionColumn < 0) {
								continue;
							}

							if (isset($input[$lastPositionRow][$lastPositionColumn]) &&
								$input[$lastPositionRow][$lastPositionColumn] == '#') {
								// Yay, we found a rotated square!
								$squares++;
							}
						}

					}
				}
			}



		}

	}

	return $squares;
}

var_dump(part1($input));
var_dump(part2($input));
