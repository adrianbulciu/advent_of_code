<?php

$data = file('./input.txt', FILE_IGNORE_NEW_LINES);

function part1($data) {
	$result = [];

	foreach($data as $id) {
		if (! isset($result[$id])) {
			$result[$id] = 1;
		}
		else {
			$result[$id] += 1;
		}
	}

	arsort($result);
	$keys = array_keys($result);

	var_dump($keys[0] * $keys[1] * $keys[2]);
}

function part2($data) {
	$result = [];

	foreach($data as $id) {
		if (! isset($result[$id])) {
			$result[$id] = 1;
		}
		else {
			$result[$id] += 1;
		}
	}

	asort($result);
	$keys = array_keys($result);

	var_dump($keys[0] * $keys[1] * $keys[2]);
}


part1($data);
part2($data);
