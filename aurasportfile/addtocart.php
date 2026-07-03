<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="style cart.css">
</head>
<body>

<h1>Your Cart</h1>

<?php
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        echo "<div class='cart-item'>";
        echo "<p><strong>".$item['name']."</strong></p>";
        echo "<p>RM ".$item['price']."</p>";
        echo "</div>";
    }
} else {
    echo "<p>Your cart is empty.</p>";
}
?>

</body>
</html>