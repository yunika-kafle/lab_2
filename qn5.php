<?php
// Function to calculate area of a triangle
function triangleArea($base, $height) {
    return 0.5 * $base * $height;
}

$result = "";
if (isset($_POST['submit'])) {
    $base = $_POST['base'];
    $height = $_POST['height'];

    if (is_numeric($base) && is_numeric($height) && $base > 0 && $height > 0) {
        $result = "Area of Triangle = " . triangleArea($base, $height);
    } else {
        $result = "Please enter valid positive numbers.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Triangle Area Calculator</title>
</head>
<body>

<h2>Calculate Area of Triangle</h2>

<form method="post">
    Base: <input type="number" step="0.01" name="base" required><br><br>
    Height: <input type="number" step="0.01" name="height" required><br><br>
    <input type="submit" name="submit" value="Calculate Area">
</form>

<?php
if ($result !== "") {
    echo "<h3>$result</h3>";
}
?>

</body>
</html>
