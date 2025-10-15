<?php
// Simple Array
$numbers = [1,44,55,22]; //Creating with just the square bracket
$fruits = array('apple', 'orange', 'pear'); //Creating with the array function 

print_r($numbers); //To view an array
var_dump($numbers); //Shows us more information
echo $fruits[1]; //Printing out indexes

// Associative Array
$colors = [
    1 => 'red',
    4 => 'blue',
    6 => 'green'
];

echo $colors[4];

$hex = [
    'red' => '#f00',
    'blue' => '#00f',
    'green' => '#0f0'
];

echo $hex['blue'];

$person = [
    'first_name' => 'Brad',
    'last_name' => 'Traversy',
    'email' => 'brad@gmail.com'
];

echo $person['first_name'];

// Multidimensional Array
$people = [
    [
        'first_name' => 'Brad',
        'last_name' => 'Traversy',
        'email' => 'brad@gmail.com'
    ],
    [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'john@gmail.com'
    ],
    [
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@gmail.com'
    ]
];

echo $people[1]['email'];
var_dump(json_encode($people));
?>