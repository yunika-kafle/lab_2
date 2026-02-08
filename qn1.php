<?php
// Creating variables of different datatypes
$integerVar = 25;
$floatVar = 3.14;
$stringVar = "Hello PHP";
$booleanVar = true;
$arrayVar = array(10, 20, "PHP", 40.5);
$nullVar = null;

// ---------------------------------------
// a) Print all data using echo and print
// ---------------------------------------
echo "Using echo:<br>";
echo "Integer: $integerVar <br>";
echo "Float: $floatVar <br>";
echo "String: $stringVar <br>";
echo "Boolean: " . ($booleanVar ? "true" : "false") . "<br>";
echo "Null Value: ";
echo $nullVar; // prints nothing
echo "<br><br>";

print "Using print:<br>";
print "Integer: $integerVar <br>";
print "Float: $floatVar <br>";
print "String: $stringVar <br>";
print "Boolean: " . ($booleanVar ? "true" : "false") . "<br><br>";

// ---------------------------------------
// b) Display array using print_r and var_dump
// ---------------------------------------
echo "<b>Using print_r for array:</b><br>";
print_r($arrayVar);
echo "<br><br>";

echo "<b>Using var_dump for array:</b><br>";
var_dump($arrayVar);
echo "<br><br>";

// ---------------------------------------
// c) Checking datatypes
// ---------------------------------------
echo "<b>Datatype Checking:</b><br>";

echo "integerVar is integer? : " . (is_int($integerVar) ? "Yes" : "No") . "<br>";
echo "floatVar is float? : " . (is_float($floatVar) ? "Yes" : "No") . "<br>";
echo "stringVar is string? : " . (is_string($stringVar) ? "Yes" : "No") . "<br>";
echo "booleanVar is boolean? : " . (is_bool($booleanVar) ? "Yes" : "No") . "<br>";
echo "arrayVar is array? : " . (is_array($arrayVar) ? "Yes" : "No") . "<br>";
echo "nullVar is null? : " . (is_null($nullVar) ? "Yes" : "No") . "<br>";

?>
