<?php
$students = ["Ram", "Sita", "Hari"];

array_push($students, "Gita", "Laxman");
array_pop($students);

echo "Total Students: " . count($students) . "<br>";
echo in_array("Ram", $students) ? "Ram is in the list" : "";
?>
