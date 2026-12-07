<?php

class Node
{
	public $value;
	public $children = [];

	public function __construct($value)
	{
		$this->value = $value;
	}
}

function processInstruction($current, $new) {
	return match($new) {
		'[5]' => (int) $current .= 5,
		'[3]' => (int) $current .= 3,
		'[*6]' => ((int) $current) * 6,
		'[*7]' => ((int) $current) * 7,
		'[/3]' => floor((int) $current / 3),
		'[1->9]' => str_replace('1', '9', (string) $current),
		'[0->9]' => str_replace('0', '9', (string) $current),
		'[oct]' => decoct((int) $current),
		'[bksp]' => strlen((string) $current) == 1 ? 0 : substr((string) $current, 0, strlen((string) $current) - 1)
	};
}


$input = explode(' ', trim(file_get_contents('./input.txt')));
$root = new Node(0);
$levels = 3;
$level = 0;

$queue = [[$root]];


while($level < $levels) {
	$nodes = array_shift($queue);
	$nextLevel = [];

	foreach ($nodes as $node) {
		foreach ($input as $ins) {
			$n = new Node($ins);
			$node->children[] = $n;
			$nextLevel[] = $n;
		}
	}

	if (count($nextLevel)) {
		$queue[] = $nextLevel;
	}

	$level++;
}


$queue = [[[$root, 0]]];
$results = [];

while (count($queue)) {
	$nodes = array_shift($queue);
	$nextLevel = [];

	foreach ($nodes as $data) {
		$node = $data[0];
		$currentValue = $data[1];

		if (! count($node->children)) {
			$results[] = $currentValue;
		}

		foreach ($node->children as $nc) {
			$newValue = (string) processInstruction($currentValue, $nc->value);
			$nextLevel[] = [$nc, $newValue];
		}
	}

	if (count($nextLevel)) {
		$queue[] = $nextLevel;
	}
}

var_dump(array_sum(array_unique($results)));

