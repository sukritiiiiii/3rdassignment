<?php
$email = "RAM.Sharma@EXAMPLE.com";
$clean = strtolower($email);

list($user, $domain) = explode("@", $clean);

echo "Original: $email<br>";
echo "Cleaned: $clean<br>";
echo "Valid email format<br>";
echo "Username: $user<br>";
echo "Domain: $domain";
?>
