<?php
$items = [
    ["name"=>"Laptop","price"=>75000],
    ["name"=>"Mouse","price"=>500],
    ["name"=>"Keyboard","price"=>1200]
];

$subtotal = array_sum(array_column($items,"price"));
$vat = $subtotal * 0.13;
$total = $subtotal + $vat;

echo "Subtotal: Rs. " . number_format($subtotal,2) . "<br>";
echo "VAT: Rs. " . number_format($vat,2) . "<br>";
echo "TOTAL: Rs. " . number_format($total,2);
?>
