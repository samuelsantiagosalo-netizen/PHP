<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Results</title>
</head>
<body>
    <?php
        if (!empty($_GET)) {
            $n1 = $_GET["number1"];
            $n2 = $_GET["number2"];

            echo "Addition: " . ($n1 + $n2) . "<br>";
            echo "Subtraction: " . ($n1 - $n2) . "<br>";
            echo "Multiplication: " . ($n1 * $n2) . "<br>";
            echo "Division: " . ($n1 / $n2) . "<br>";
            echo "Modulus: " . ($n1 % $n2) . "<br>";
        }
    ?>
</body>
</html>