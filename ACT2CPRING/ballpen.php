<?php
$item = "Ballpen";
$quantity = 10;
$pricePerItem = 20;
$discountRate = 0.10; 
$amountPaid = 300;


$totalBeforeDiscount = $quantity * $pricePerItem;
$discount = $totalBeforeDiscount * $discountRate;
$totalAfterDiscount = $totalBeforeDiscount - $discount;
$change = $amountPaid - $totalAfterDiscount;

echo "<b> Purchase Summary\n<br> <\b>";
echo "Item: $item\n<br>";
echo "Quantity: $quantity\n<br>";
echo "Price per item: P$pricePerItem\n<br>";
echo "Total before discount: P$totalBeforeDiscount\n<br>";
echo "Discount (10%): P$discount\n<br>";
echo "Total after discount: P$totalAfterDiscount\n<br>";
echo "Amount paid: P$amountPaid\n<br>";
echo "Change: P$change\n<br>";
?>