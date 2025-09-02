<?php
// Array declaration can contain any types
$example = ['Mike', 50.2, true, ['10', '20']];

// Array declaration
$names = ['Mike', 'Peter', 'Shawn', 'John'];

// Direct access to a specific element
echo $names[1]; // output Peter

// How to access an array in an array
echo $example[3][1]; // 20

// Add an element to an array
$names[] = 'Micheal';

// Array merge
$array1 = ['A', 'B'];
$array2 = ['C', 'D'];
$array3 = array_merge($array1, $array2);

// Merge with spreading operator (also works with associative array)
$array3 = [...$array1, ...$array2];

// Array Concat with Spread Operator
$names = ['Mike', 'Peter', 'Paul'];
$people = ['John', ...$names]; // ['John', 'Mike', 'Peter', 'Paul']

// Remove array entry:
unset($names[1]); // Remove 'Peter' by index

// Array to string
echo implode(', ', $names); // output Mike, Paul

// String to Array
$text = 'Mike,Shawn,John';
print_r(explode(',', $text)); // ['Mike', 'Shawn', 'John']

// Loop for each array entry
foreach ($names as $name) {
    echo 'Hello ' . $name . "\n";
}

// Number of items in an Array
echo count($names);

// Associative array declaration (key => value):
$person = ['age' => 45, 'genre' => 'men'];

// Add to associative array:
$person['name'] = 'Mike';

// Loop associative array key => value:
foreach ($person as $key => $value) {
    echo $key . ' : ' . $value . "\n";
}

// Check if a specific key exists
echo array_key_exists('age', $person) ? 'true' : 'false';

// Return keys
print_r(array_keys($person)); // ['age', 'genre', 'name']

// Return values
print_r(array_values($person)); // [45, 'men', 'Mike']

// Array filter (return a filtered array)
$peopleArr = [
    (object)['name' => 'Mike', 'active' => true],
    (object)['name' => 'Paul', 'active' => false],
    (object)['name' => 'John', 'active' => true],
];
$filteredPeople = array_filter($peopleArr, function ($person) {
    return $person->active;
});

// Array map (return transformed array):
$onlyNames = array_map(function ($person) {
    return ['name' => $person->name];
}, $peopleArr);

// Search associative array
$items = [
    ['id' => '100', 'name' => 'product 1'],
    ['id' => '200', 'name' => 'product 2'],
    ['id' => '300', 'name' => 'product 3'],
    ['id' => '400', 'name' => 'product 4'],
];

// Search all value in the 'name' column
$found_key = array_search('product 3', array_column($items, 'name'));
// return 2