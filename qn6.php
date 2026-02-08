<!DOCTYPE html>
<html>
<head>
    <title>Age in Days</title>
</head>
<body>

<h2>Convert Age (Years) to Days</h2>

<form method="post">
    Enter Age (Years): 
    <input type="number" name="age" required><br><br>
    <input type="submit" value="Convert">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $years = $_POST['age'];

    function ageInDays($years) {
        return $years * 365;
    }

    echo "<h3>Age in Days = " . ageInDays($years) . "</h3>";
}
?>

</body>
</html>

