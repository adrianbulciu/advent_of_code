<?php

$input = file('./input.txt', FILE_IGNORE_NEW_LINES);


function part1($input) {
	$relations = [];

	foreach ($input as $inp) {
		$link = explode('-', $inp);
		$source = $link[0];
		$neighbours = explode(',', $link[1]);

		foreach ($neighbours as $neighbour) {
			$relations[$source][] = $neighbour;
			$relations[$neighbour][] = $source;
		}
	}

	uasort($relations, fn($a, $b) => count($a) < count($b) ? 1 : 0);
	$corners = array_keys(array_filter($relations, fn($rl) => count($rl) == 2));
	$nodes =  array_filter($relations, fn($rl) => count($rl) !== 2);

	// Find the node that has the same path lenght to each corner, that's the center
	// So run find shortest path looped for each corner

	foreach($nodes as $key => $source) {
		$cornerSteps = null;
		$visitedCorners = 0;
		$visited = [];
		$queue = [ [0, $key] ];

		while (count($queue)) {
			list($steps, $n) = array_shift($queue);
			$steps++;

			if (isset($visited[$n])) {
				continue;
			}

			$visited[$n] = 1;

			if (in_array($n, $corners)) {
				$visitedCorners++;

				if ($cornerSteps == null) {
					// First corner
					$cornerSteps = $steps;
					continue;
				}

				// Another corner
				if ($cornerSteps != $steps) {
					// If steps do not match, the source node is not the center, break
					break;
				}

				if ($visitedCorners == 4) {
					return $key;
				}

				continue;
			}

			foreach ($nodes[$n] as $neigb) {
				// Todo here we could also take into account steps to this node
				if (isset($visited[$neigb])) {
					continue;
				}

				$queue[] = [$steps, $neigb];
			}
		}
	}

	/* return $corners; */
}

var_dump(part1($input));
