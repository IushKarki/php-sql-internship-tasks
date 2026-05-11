<?php 

$cart = [
    "Mobile" => ["price" => 15000, "quantity" => 2],
    "Laptop" => ["price" => 50000, "quantity" => 1]
];

$grandTotal = 0;

# total price calc
foreach($cart as $product => $details){
    $totalPrice = $details["price"] * $details["quantity"];
    echo $product . ": " . $totalPrice . "<br>";
    $grandTotal += $totalPrice;

}

echo "Grand Total: " . $grandTotal . "<br>";

$discount = 0;
if($grandTotal > 50000){
    $discount = $grandTotal * 0.1;
}

$payableAmount = $grandTotal - $discount;

echo "Discount: " . $discount . "<br>";
echo "Payble Amount: " . $payableAmount;



?>