<?php
$result_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    

    if (isset($_POST['number']) && is_numeric($_POST['number'])) {
        
    
        $number = (int)$_POST['number'];
        
    
        if ($number % 2 == 0) {
            $result_message = "The number $number is an **Even** number.";
        } else {
            $result_message = "The number $number is an **Odd** number.";
        }
        
    } else {
       
        $result_message = "Please enter a valid whole number.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Odd or Even Checker</title>
</head>
<body>

    <h2>Odd or Even Number Checker</h2>
    
    <?php if ($result_message): ?>
        <p style="font-size: 1.2em; color: navy; font-weight: bold;"><?php echo $result_message; ?></p>
        <hr>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="number">Enter a whole number:</label><br>
        <input type="number" id="number" name="number" required><br><br>
        
        <input type="submit" value="Check Number">
    </form>

</body>
</html>