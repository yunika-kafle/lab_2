<?php
// Define PI as constant
define("PI", 3.1415926535);

$area = "";
if (isset($_POST['submit'])) {
    $radius = $_POST['radius'];

    if (is_numeric($radius) && $radius > 0) {
        $area = PI * $radius * $radius;
    } else {
        $area = "Please enter a valid radius.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Area of Circle</title>
</head>
<body>

<h2>Calculate Area of Circle</h2>

<form method="post">
    Enter Radius: <input type="number" step="0.01" name="radius" required>
    <br><br>
    <input type="submit" name="submit" value="Calculate">
</form>

<?php
if ($area !== "") {
    echo "<h3>Result: $area</h3>";
}
?>

</body>
</html>
