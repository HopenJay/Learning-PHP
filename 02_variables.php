<?php
$name = 'Brad'; //String
$age = 40; //Integer
$has_kids = true; //Booleans
$cash_on_hand = 20.75; //Float

echo $has_kids; //Booleans
var_dump($has_kids); //Booleans
var_dump($cash_on_hand); //Float
echo $name . ' is ' . $age . ' years old'; //Concantenationg
echo "$name is $age years old"; //Using double quotes
$x = '5' + '5'; //Addition
var_dump($x);
echo 10 - 5; //Subtraction
echo 5 * 6; //Multiplication
echo 10 / 2; //Division
echo 10 % 3; //Modulus

//CONSTANT:
define('HOST', 'localhost');
define('DB_NAME', 'dev_db');

echo HOST;
?>