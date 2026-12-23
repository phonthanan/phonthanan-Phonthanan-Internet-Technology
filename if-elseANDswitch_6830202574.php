<!DOCTYPE html>
<html>
<body>

<?php

$age = 20;
echo "Age: {$age}<br>";

if ($age >= 20) {
    echo 'สามารถทำนิติกรรมและสัญญาได้<br>';
} else {
    echo 'ไม่สามารถทำนิติกรรมและสัญญาได้<br>';
}

$day = "Friday";

switch ($day) {
  case "Monday":
    echo "Your Opposite color is red!";
    break;
  case "Tuesday":
    echo "Your Opposite color is Cream!";
    break;
  case "Wednesday":
    echo "Your Opposite color is Pink!";
    break;
  case "Thursday":
    echo "Your Opposite color is Purple!";
    break;
  case "Friday":
    echo "Your Opposite color is Gray!";
    break;
  case "Saturday":
    echo "Your Opposite color is Green!";
    break;
  case "Sunday":
    echo "Your Opposite color is Blue!";
    break;
}

?>

</body>
</html>