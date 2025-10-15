<?php
$string = 'Hello World';

//Get the length of a string
echo strlen($string);
echo('<br>');
//Find the position of the first occurence of a substring in a string
echo strpos($string, 'o');
echo('<br>');
//Find the position of the last occurence of a substring in a string
echo strrpos($string, 'o');
echo('<br>');
//Reverse a string
echo strrev($string);
echo('<br>');
//Convert all characters to lowercase
echo strtolower($string);
echo('<br>');
//Convert all characters to uppercase
echo strtoupper($string);
echo('<br>');
//Uppercase the first character of each word
echo ucwords($string);
echo('<br>');
//String replace
echo str_replace('World', 'Everyone', $string);
echo('<br>');
//Return portion of a string specified by the offset and length
echo substr($string, 0, 5);echo('<br>');
echo substr($string, 5);
echo('<br>');
//Starts with
if (str_starts_with($string, 'Hello')) {
    echo 'YES';
}
echo('<br>');
//Ends with
if (str_ends_with($string, 'ld')) {
    echo 'YES';
}
echo('<br> <br>');
// HTML_ENTITIES and HTML SPECIAL CHAR
$string2 = '<script>alert(1)</script>';
echo htmlspecialchars($string2);
echo('<br> <br>');
printf('%s likes to %s', 'Brad', 'code'); //For formatted string. It's also good for when you have users providing data. And we use what are call3d specifiers. e.g. '%s'-which is specifier for a string and I can check the php documentation for all of them. %d is probably for number, %f for float
echo('<br> <br>');
printf('1+1=%d', 1+1);
?>