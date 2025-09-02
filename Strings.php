<?php
// String can use single quote
$name = 'Yunachan';
// or double quote
$name = "Yunachan";

// Double quote string can escape characters \n = new line  \t = tab  \\ = backslash
echo "Hello Yunachan\nHello YuukiYuna";

// Double quote string can do interpolation
echo "Hello $name";

// string concat
echo 'Hello ' . $name;

// string length
echo strlen($name);

// Remove space(s) before and after
$text = "  Hello World  ";
echo trim($text);

// Convert to lowercase / uppercase
$email = "Yunachan@gmail.com";
echo strtolower($email);
echo strtoupper($name);

// Converts the first character to uppercase
echo ucfirst($name);  // 'Yunachan' 

// Replace text a by text b in $text
echo str_replace('a', 'b', $text);

// String Contains (PHP 8)
echo str_contains($name, 'ke') ? 'true' : 'false'; // true

// Find numeric position of first occurrence 
$pos = strpos($name, 'k'); // false (karena 'k' tidak ada di 'Yunachan')

// Returns portion of string (offset / length)
if ($pos !== false) {
    echo substr($name, 0, $pos);
} else {
    echo $name;
}