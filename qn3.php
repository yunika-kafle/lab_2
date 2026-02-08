<?php
// Function to convert minutes to seconds
function minutesToSeconds($minutes) {
    return $minutes * 60;
}

$result = "";
if (isset($_POST['submit'])) {
    $minutes = $_POST['minutes'];

    if (is_numeric($minutes) && $minutes >= 0) {
        $result = minutesToSeconds($minutes) . " seconds";
    } else {
        $result = "Please enter a valid number of minutes.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Minutes to Seconds Converter</title>
</head>
<body>

<h2>Convert Minutes to Seconds</h2>

<form method="post">
    Enter Minutes: 
    <input type="number" name="minutes" required>
    <br><br>
    <input type="submit" name="submit" value="Convert">
</form>

<?php
if ($result !== "") {
    echo "<h3>Result: $result</h3>";
}
?>

</body>
</html>
