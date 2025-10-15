<?php
    function registerUser($email) {
        global $y;
        $x = 10;
        echo $email . ' User registered';
    }
 
    registerUser('Brad');

    function sum($n1 = 4, $n2 = 5) {
        return $n1 + $n2;
    }

    $number = sum();
    echo $number;


    $subtract = function($n1, $n2) {
        return $n1 - $n2;
    };

    echo $subtract(10,5);

    // Arrow function
    $multiply = fn($n1, $n2) => $n1 * $n2;
    echo $multiply(9, 9);
?>