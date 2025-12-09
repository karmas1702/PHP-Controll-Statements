<?php
$Candy_Belts = 20;
$Gummy_Bear = 50;
$Jelly_Beans = 6;
$subtotal = $Candy_Belts + $Gummy_Bear + $Jelly_Beans;
$tax = $subtotal * 0.12;
$total = $subtotal + $tax;
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Expressions & Operators</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <h1>SHOPPING CART</h1>
        <p>Subtotal: ₱<?php echo $subtotal; ?></p>
        <p>Tax: ₱<?php echo $tax; ?></p>
        <p>Total: ₱<?php echo $total; ?></p>
    </body>
</html>


