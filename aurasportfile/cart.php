<?php
session_start();

// Ensure cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Increase quantity
    if (isset($_POST['increase_id'])) {
        $id = (int) $_POST['increase_id'];
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        }
    }

    // Decrease quantity
    if (isset($_POST['decrease_id'])) {
        $id = (int) $_POST['decrease_id'];
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']--;
            if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                unset($_SESSION['cart'][$id]); // remove if zero
            }
        }
    }

    // Remove item completely
    if (isset($_POST['remove_id'])) {
        $removeId = (int) $_POST['remove_id'];
        if (isset($_SESSION['cart'][$removeId])) {
            unset($_SESSION['cart'][$removeId]);
        }
    }

    // Clear entire cart
    if (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
    }
}

// Cart data
$cart = $_SESSION['cart'];
$cartCount = 0;
$total = 0;

foreach ($cart as $item) {
    $cartCount += $item['quantity'];
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Cart - Aura Sports</title>

<style>
    body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; }

    /* Top Bar */
    .topbar {
        width: 100%;
        height: 70px;
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 25px;
    }

    .logo img { height: 55px; }

    .cart-icon { position: relative; }
    .cart-count {
        position: absolute;
        top: -5px;
        right: -10px;
        background: #0078ff;
        color: white;
        padding: 2px 7px;
        border-radius: 50%;
        font-size: 12px;
        font-weight: bold;
    }

    main {
        max-width: 900px;
        margin: 30px auto;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.06);
    }

    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }

    th { background: #f9fafb; }

    .btn {
        padding: 8px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        color: white;
        font-size: 14px;
        font-weight: 600;
    }

    .remove-btn { background: #d62828; }
    .clear-btn { background: #6b7280; }
    .checkout-btn { background: #0078ff; }

    .empty-box {
        text-align: center;
        padding: 40px 0;
        color: #555;
        font-size: 18px;
    }

    /* quantity controls */
    .qty-form {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .qty-btn {
        background: #e5e7eb;
        border: none;
        padding: 4px 10px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
    }

    .qty-btn:hover {
        background: #d1d5db;
    }

    .qty-value {
        min-width: 20px;
        text-align: center;
        font-weight: 600;
    }
</style>
</head>

<body>

<!-- Top Bar -->
<div class="topbar">

    <div class="logo">
        <a href="index.php"><img src="LOGO.AURA (1).png" alt="Aura Sports"></a>
    </div>

    <h2>Your Cart</h2>

    <a href="cart.php" class="cart-icon">
        <img src="cart_photo-removebg-preview.png" width="45" alt="Cart">
        <span class="cart-count"><?php echo $cartCount; ?></span>
    </a>
</div>

<main>

<?php if ($cartCount === 0): ?>

    <div class="empty-box">
        Your cart is empty.
    </div>

<?php else: ?>

    <table>
        <tr>
            <th style="width:40%;">Item</th>
            <th style="width:20%;">Quantity</th>
            <th style="width:15%;">Price (RM)</th>
            <th style="width:15%;">Subtotal (RM)</th>
            <th style="width:10%;"></th>
        </tr>

        <?php foreach ($cart as $id => $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']); ?></td>

                <!-- Quantity with - and + -->
                <td>
                    <form method="post" class="qty-form">
                        <button type="submit" name="decrease_id" value="<?= $id ?>" class="qty-btn">-</button>
                        <span class="qty-value"><?= (int)$item['quantity']; ?></span>
                        <button type="submit" name="increase_id" value="<?= $id ?>" class="qty-btn">+</button>
                    </form>
                </td>

                <td>RM <?= number_format($item['price'], 2); ?></td>
                <td>RM <?= number_format($item['price'] * $item['quantity'], 2); ?></td>

                <!-- Remove button -->
                <td>
                    <form method="post">
                        <input type="hidden" name="remove_id" value="<?= $id ?>">
                        <button class="btn remove-btn">Remove</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

        <tr>
            <td colspan="3"><strong>Total</strong></td>
            <td><strong>RM <?= number_format($total, 2); ?></strong></td>
            <td></td>
        </tr>
    </table>

    <div style="margin-top: 15px; text-align: right;">
        <form method="post" style="display:inline;">
            <button name="clear_cart" class="btn clear-btn">Clear Cart</button>
        </form>

        <!-- Link to checkoutpage.html -->
        <a href="checkout.php" class="btn checkout-btn">Checkout</a>
    </div>

<?php endif; ?>

</main>

</body>
</html>
