<?php
echo "Hello, World!<br>"; // question 1
echo "Hello, Weixi Chen<br>";
?>



<?php
$name = "Weixi Chen";// question 2
$age = 22;

echo "My name is $name and I am $age years old.<br>";

$name = "Bob";
$age = 35;

echo "After modification:<br>";
echo "My name is $name and I am $age years old.<br>";
?>

<?php

$num1 = 42;
$num2 = 7;

$sum = $num1 + $num2;// question 3
echo "The sum of $num1 and $num2 is $sum.<br>";

$difference = $num1 - $num2;
echo "The difference between $num1 and $num2 is $difference.<br>";


$product = $num1 * $num2;
echo "The product of $num1 and $num2 is $product.<br>";


if ($num2 != 0) {
    $quotient = $num1 / $num2;
    echo "The quotient of $num1 divided by $num2 is $quotient.<br>";
} else {
    echo "Cannot divide by zero.<br>";
}

$remainder = $num1 % $num2;
echo "The remainder when $num1 is divided by $num2 is $remainder.<br>";

?>

<?php
$grade = 85; //question 4

echo "Student's score: $grade<br>";

if ($grade >= 90) {
    // 90-100 -> A
    echo "Letter Grade: A";
} 

elseif ($grade >= 80) {
    // 80-89 -> B
    echo "Letter Grade: B";
} 

elseif ($grade >= 70) {
    // 70-79 -> C
    echo "Letter Grade: C";
} 

else {
    // Below 70 -> Failing
    echo "Letter Grade: Failing";
}
?>

<?php

echo "Counting from 1 to 10:<br>";//q5

for ($i = 1; $i <= 10; $i++) {
    echo "$i<br>";
}

echo "-------------------<br>";

$number = 5;
echo "The $number Times Table:<br>";

for ($multiplier = 1; $multiplier <= 10; $multiplier++) {
    $result = $number * $multiplier;
    
    // Output format: 5 x 1 = 5
    echo "$number x $multiplier = $result<br>";
}

?>


<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : 'Guest';
    $age = isset($_POST['age']) ? htmlspecialchars($_POST['age']) : 'unknown';
    
    
    echo "<h1>Hello, $name! You are $age years old.</h1>";
    
    
    exit(); 
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Information Form</title>
</head>
<body>

    <h2>Please Enter Your Information</h2>
    
    <form method="POST" action="">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>
        
        <label for="age">Age:</label><br>
        <input type="number" id="age" name="age" required><br><br>
        
        <input type="submit" value="Submit Information">
    </form>

</body>
</html>