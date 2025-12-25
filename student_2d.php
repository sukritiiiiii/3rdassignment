<?php
$students = [
    ["Ram", 20, "BCA"],
    ["Sita", 19, "BIT"],
    ["Hari", 21, "BCA"]
];

$i = 1;
foreach ($students as $s) {
    echo "Student $i: $s[0], Age: $s[1], Faculty: $s[2]<br>";
    $i++;
}
?>
