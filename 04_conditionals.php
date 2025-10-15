<?php
$age = 17;

if($age >= 18) {
    echo 'You are old enought to vote';
} else {
    echo 'Sorry, you are not old enough to vote';
}

$t = date("H");

if($t < 12) {
    echo 'Good Morning';
} else if ($t < 17) {
    echo 'Good Afternoon';
} else {
    echo 'Good Evening';
}

if (true) {
    echo 123;
}

$posts = ['First Post'];

if(!empty($posts)) {
    echo 123;
} else {
    echo 'No Posts';
}


// Ternary Operators:
echo !empty($posts) ? $posts[0] : 'No Posts';

$firstPost = !empty($posts) ? $posts[0] : 'No Posts';
$firstPost = !empty($posts) ? $posts[0] : null;

$firstPost = $posts[0] ?? null; // Using coalescing operator.
echo $firstPost;

// Switches
$favcolor = 'red';

switch($favcolor) {
    case 'red':
        echo 'Your favorite color is red';
        break;
    case 'blue':
        echo 'Your favorite color is blue';
        break;
    case 'green':
        echo 'Your favorite color is green';
        break;
    default:
        echo 'Your fvorite color is not red, green or blue';
}
?>