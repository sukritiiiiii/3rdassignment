<?php
$comment = "This is a damn good product but the service is hell";
$badWords = ["damn", "hell"];
$count = 0;

$censored = $comment;
foreach ($badWords as $word) {
    if (str_contains($censored, $word)) {
        $censored = str_replace($word, "****", $censored);
        $count++;
    }
}

echo "Original: $comment<br>";
echo "Censored: $censored<br>";
echo "Words censored: $count";
?>
