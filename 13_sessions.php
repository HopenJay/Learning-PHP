<?php
session_start(); //Whenever you want to start a session, you have to use session start.
if(isset($_POST['submit'])){
$username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS); //filter_input
$password = htmlspecialchars($_POST['password']); //htmlspecialchars

// $name = filter_var($_POST['name'], FILTER_SANITIZE_SPECIAL_CHARS);
if($username == 'john' && $password == 'password') {
    $_SESSION['username'] = $username;
    header('Location: /Learning PHP/extras/dashboard.php');
} else {
    echo 'Incorrect LogIn';
}
echo $name;
}
?>

<a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?name=John&age=30">Click</a>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
    <div>
        <label for="
        username">Username:</label>
        <input type="text" name="username" id="">
    </div>
    <div>
        <label for="
        password">Password:</label>
        <input type="password" name="password" id="">
    </div>
</form>
    <input type="submit" value="Submit" name="submit">