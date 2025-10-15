<?php
$fruits = ['apple', 'orange', 'pear'];

// Get length
echo count($fruits);


//  Search array
var_dump(in_array('apple', $fruits));

// Add to array
$fruits[] = 'grape'; //to the ending
array_push($fruits, 'blueberry', 'strawberry'); //to the ending
array_unshift($fruits, 'mango'); //to the beginning

// Remove from array
array_pop($fruits); //from the end
array_shift($fruits); //from the beginning
unset($fruits[2]); //to remove specific values. Note: It also removes the index as well.

// Split into 2 chunks
$chunked_array = array_chunk($fruits, 2);
print_r($chunked_array); //To split your array into chunk with each chunk becoming a nested array.

//Concantenate/Merge arrays:
$arr1 = [1,2,3];
$arr2 = [4,5,6];

$arr3 = array_merge($arr1, $arr2);
print_r($arr3); 

// Using the spread operator
$arr4 = [...$arr1, ...$arr2];
print_r($arr4); //Note: The spread operator is also used in js
echo('<br>');
echo('<br>');
// Combining Arrays:
$a = ['green', 'red', 'yellow'];
$b = ['avocado', 'apple', 'banana'];

$c = array_combine($a, $b); //array_combine essentially jsut uses the first value as key and the second value as values/property in the array.
print_r($c);
echo('<br>');

$keys = array_keys($c); //Getting n array of just keys
print_r($keys);
echo('<br>');
$flipped = array_flip($c); //flipping the array so that the keys become the values n the values become the keys
print_r($flipped);
echo('<br>');
echo('<br>');
// Creating a range of numbers
$numbers = range(1,20); //To give a range of numbers

print_r($numbers);
echo('<br> <br>');

$new_numbers = array_map(function($number) {
    return "Number ${number}";
}, $numbers);

print_r($new_numbers);
echo('<br> <br>');

$less_than_10 = array_filter($numbers, fn($number) => $number <= 10);
print_r($less_than_10);
echo('<br> <br>');

$sum = array_reduce($numbers, fn($carry, $number) => $carry + $number);

var_dump($sum);
?>