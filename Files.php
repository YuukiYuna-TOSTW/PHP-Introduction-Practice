<?php
// Get the current dir
$current_dir = __DIR__;

// Check if file exist
$file_path = $current_dir . '/posts/first.txt';
if (file_exists($file_path)) {
    echo "File exists: $file_path<br>";
}

// Read file content into one variable
$post = '';
if (file_exists($file_path)) {
    $post = file_get_contents($file_path);
    echo $post . "<br>";
}

// File read
$test_file_path = $current_dir . '/test.txt';
if (file_exists($test_file_path)) {
    $file_read = fopen($test_file_path, "r");
    if ($file_read) {
        // Output lines until EOF is reached
        while (!feof($file_read)) {
            $line = fgets($file_read);
            echo $line . "<br>";
        }
        fclose($file_read);
    } else {
        echo "Unable to open file test.txt<br>";
    }
} else {
    echo "File test.txt does not exist<br>";
}

// File write (csv)
$file = fopen('export.csv', 'a');
$array = ['name' => 'Mike', 'age' => 45];

// Write key name as csv header (only if file is empty)
if ($file && ftell($file) === 0) {
    fputcsv($file, array_keys($array));
}

// Write lines (format as csv)
fputcsv($file, $array); // array asosiatif tunggal
fclose($file);
