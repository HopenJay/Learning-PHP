<?php
if(isset($_POST['submit'])){
$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS); //filter_input
$age = htmlspecialchars($_POST['age']); //htmlspecialchars

// $name = filter_var($_POST['name'], FILTER_SANITIZE_SPECIAL_CHARS);
echo $name;
}
?>

<a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?name=John&age=30">Click</a>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
    <div>
        <label for="
        name">Name:</label>
        <input type="text" name="name" id="">
    </div>
    <div>
        <label for="
        age">Age:</label>
        <input type="text" name="age" id="">
    </div>
</form>
    <input type="submit" value="Submit" name="submit">