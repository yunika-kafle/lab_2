<?php
// Function to return sum of two numbers
function addNumbers($a, $b) {
    return $a + $b;
}

$result = "";
if (isset($_POST['submit'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];

    if (is_numeric($num1) && is_numeric($num2)) {
        $result = "Sum = " . addNumbers($num1, $num2);
    } else {
        $result = "Please enter valid numbers.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Two Numbers</title>
</head>
<body>

<h2>Add Two Numbers</h2>

<form method="post">
    Number 1: <input type="number" name="num1" required><br><br>
    Number 2: <input type="number" name="num2" required><br><br>
    <input type="submit" name="submit" value="Calculate Sum">
</form>

<?php
if ($result !== "") {
    echo "<h3>$result</h3>";
}
?>

</body>
</html>
