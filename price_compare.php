<?php
$prices = [
    "Amazon" => 5000,
    "Flipkart" => 4500,
    "eBay" => 4800,
    "Snapdeal" => 5200
];

asort($prices);
foreach ($prices as $site => $price) {
    echo "$site: Rs. $price<br>";
}
?>
