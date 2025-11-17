<?php

@include_once __DIR__ . '/vendor/autoload.php';

// Kirby::plugin('peripteraptos/hyperwind-kirby', [
// 	// plugin magic happens here
// ]);


function wx(array $config): callable
{
	return \Hyperwind\wx($config);
}

function styled(string $defaultAs, array $config = []): callable
{
	return \Hyperwind\styled($defaultAs, $config);
}

function evaluate_classname(
	array $props,
	array $variants,
	array $defaultVariants = [],
	array $compoundVariants = [],
	string $defaultClassName = ''
): string {
	return \Hyperwind\evaluate_classname(
		$props,
		$variants,
		$defaultVariants,
		$compoundVariants,
		$defaultClassName
	);
}
