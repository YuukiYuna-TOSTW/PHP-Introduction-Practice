<?php
//function declaration
function name($firstName, $lastName = 'defaultvalue') {
    return "$firstName $lastName";
}

//function call
echo name('Mike', 'Taylor');

//function call with named parameters (PHP 8)
echo name(firstName: 'Mike', lastName: 'Taylor'); // order can change

//function variables params
function nameVariadic(...$params) {
    return $params[0] . " " . $params[1];
}
echo nameVariadic('Mike', 'Taylor');

// Closure function (PHP native, bukan Laravel)
$greet = function ($name) {
    return "Hello, $name";
};
echo $greet('Yunachan') . "\n";

// Arrow function (PHP 7.4+)
$greetArrow = fn($name) => "Hello, $name";
echo $greetArrow('YuukiYuna') . "\n";

// Typed parameter and typed return
function display(string $first, string $last) : string {
    return "$first $last";
}

// Typed or null
function displayNullable(?string $name) {
    return $name ?? 'No name';
}

// Union type (or)
function displayUnion(string|int $data) {
    return $data;
}

// Intersection type (and)
function count_and_iterate(Iterator&Countable $value) {
    // Implementasi fungsi
}

// Return any type (mixed)
function logInfoMixed(string $info) : mixed {
    return $info;
}

// No return (void)
function logInfoVoid(string $info) : void {
    // Implementasi fungsi
}