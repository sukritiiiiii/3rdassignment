<?php
$birthdate = "2000-05-15";
$age = date_diff(date_create($birthdate), date_create())->y;

echo "Birthdate: " . date("F d, Y", strtotime($birthdate)) . "<br>";
echo "Age: $age years old";
?>
