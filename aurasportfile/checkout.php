<?php
session_start();

// Ensure cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
$grandTotal = 0;

foreach ($cart as $item) {
    $grandTotal += $item['price'] * $item['quantity'];
}

// Handling the form submission
$successMessage = '';
$errorMessage = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check if all required fields are filled
    if (empty($_POST['name']) || empty($_POST['address']) || empty($_POST['postcode']) || empty($_POST['phone'])) {
        $errorMessage = "Please complete all shipping information fields.";
    } else {
        // Simulate order success (just for demo purposes)
        $successMessage = "Order has been received!";
        // You can store order details in the session or database here for real application
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment (Checkout)</title>
    <link rel="stylesheet" href="style1.css"> 
    <style>
        /* Checkout Specific Styles */
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .checkout-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #000;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            font-size: 14px;
        }
        input[type="text"], input[type="tel"], textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box; 
        }
        textarea {
            resize: vertical;
        }
        .payment-option {
            border: 1px solid #eee;
            padding: 15px;
            margin-top: 15px;
        }
        #cardDetails input {
            width: calc(50% - 6px); /* 50% minus small gap */
            display: inline-block;
            margin-right: 5px;
        }

        /* Order Summary Table Styles */
        #orderSummary table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        #orderSummary th, #orderSummary td {
            padding: 8px 5px;
            border-bottom: 1px dotted #eee;
            text-align: left;
        }
        #orderSummary th {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        #orderSummary tr:last-child td {
            border-bottom: none;
        }

        /* Simulated "Confirm Order & Pay" button */
        .static-button {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 30px;
            background-color: black;
            color: white;
            text-align: center;
            font-weight: bold;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 16px;
        }
        .static-button:hover {
            background-color: #333;
        }

        /* Alert box styles */
        .alert {
            padding: 15px;
            background-color: #f44336;
            color: white;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .success {
            background-color: #4CAF50;
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <h1>Proceed to Payment 💳</h1>

        <h2>Your Order Summary</h2>
        <div id="orderSummary">
            <?php if (empty($cart)): ?>
                <p style="text-align:center; color:red;">
                    Your cart is empty. Please go back to the shop and add items first.
                </p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Item</th>
                        <th style="text-align: right;">Unit Price (RM)</th>
                        <th style="text-align: center;">Quantity</th>
                        <th style="text-align: right;">Subtotal (RM)</th>
                    </tr>
                    <?php foreach ($cart as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']); ?></td>
                            <td style="text-align: right;">
                                RM <?= number_format($item['price'], 2); ?>
                            </td>
                            <td style="text-align: center;">
                                <?= (int)$item['quantity']; ?>
                            </td>
                            <td style="text-align: right;">
                                RM <?= number_format($item['price'] * $item['quantity'], 2); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <h3 style="text-align: right; margin-top: 15px;">
                    GRAND TOTAL: RM <?= number_format($grandTotal, 2); ?>
                </h3>
            <?php endif; ?>
        </div>

        <!-- Display errors or success messages -->
        <?php if ($errorMessage): ?>
            <div class="alert"><?= $errorMessage ?></div>
        <?php elseif ($successMessage): ?>
            <div class="alert success"><?= $successMessage ?></div>
            <p style="text-align: center;">
                <a href="index.php" class="static-button">Return to Homepage</a>
            </p>
        <?php else: ?>
        <form id="checkoutForm" method="post">
            <h2>1. Shipping Information</h2>
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required><br>
            
            <label for="address">Full Address:</label>
            <textarea id="address" name="address" rows="3" required></textarea><br>
            
            <label for="postcode">Postcode:</label>
            <input type="text" id="postcode" name="postcode" required><br>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" required><br>
            
            <h2>2. Payment Method</h2>
            
            <div class="payment-option">
                <input type="radio" id="card" name="paymentMethod" value="Card" checked>
                <label for="card">Debit/Credit Card (Visa/Master)</label>
                <div id="cardDetails" style="margin-top: 10px;">
                    <label>Card Number:</label>
                    <input type="text" maxlength="16" placeholder="xxxx xxxx xxxx xxxx" required>
                    <label>Expiry Date:</label>
                    <input type="text" maxlength="5" placeholder="MM/YY" style="width: 30%;">
                    <label>CVV:</label>
                    <input type="text" maxlength="3" placeholder="123" style="width: 30%;">
                </div>
            </div>
            
            <div class="payment-option">
                <input type="radio" id="fpx" name="paymentMethod" value="FPX">
                <label for="fpx">Online Banking (FPX)</label>
            </div>
            
            <div class="payment-option">
                <input type="radio" id="cod" name="paymentMethod" value="COD">
                <label for="cod">Cash On Delivery (COD)</label>
            </div>

            <button type="submit" class="static-button">Confirm Order & Pay</button>
        </form>
        <?php endif; ?>
        
        <p style="margin-top: 20px; font-size: 12px; color: #888; text-align: center;">
            [NOTE: This payment process is a simulation for presentation purposes only.]
        </p>
    </div>
</body>
</html>
