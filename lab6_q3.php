<!DOCTYPE html>
<html>
<head>
    <title>Lab 6 Q3</title>
</head>
<body>

<?php

function calculateArea($width, $height) {
    return $width * $height;
}

// Call the function
$w = 4;
$h = 2;

$area = calculateArea($w, $h);

echo "<strong>The area of a rectangle with a width of $w and $h is $area </strong>";

?>

</body>
</html>
