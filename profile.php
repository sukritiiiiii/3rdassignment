<?php
function createProfile($name, $role="student", $status="active") {
    echo "$name | $role | $status<br>";
}

createProfile("Ram");
createProfile("Sita", "admin");
createProfile("Hari", "teacher", "inactive");
?>
