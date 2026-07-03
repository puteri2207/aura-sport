<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$products = [
     ['id' => 101, 'name' => 'Running Shoes',          'price' => 375.95, 'image' => 'shoe1.jpg'],
    ['id' => 102, 'name' => 'Training Sneakers',      'price' => 328.95, 'image' => 'shoes2.jpg'],
    ['id' => 103, 'name' => 'Basketball Shoes',       'price' => 422.95, 'image' => 'shoes3.jpg'],
    ['id' => 104, 'name' => 'Court Tennis Shoes',     'price' => 350.15, 'image' => 'shoe 4.jpg'],
    ['id' => 105, 'name' => 'Trail Running Shoes',    'price' => 432.40, 'image' => 'shop1men.jpg'],
    ['id' => 106, 'name' => 'Lifestyle Sneakers',     'price' => 305.45, 'image' => 'shop7men.jpg'],
    ['id' => 107, 'name' => 'Indoor Training Shoes',  'price' => 281.95, 'image' => 'shop4men.jpg'],
    ['id' => 108, 'name' => 'Lightweight Runners',    'price' => 387.75, 'image' => 'shop4women.jpg'],
];

$addedMessage = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["product_id"])) {
    $productId = (int)$_POST["product_id"];

    foreach ($products as $product) {
        if ($product["id"] === $productId) {
            if (!isset($_SESSION["cart"][$productId])) {
                $_SESSION["cart"][$productId] = [
                    "name" => $product["name"],
                    "price" => $product["price"],
                    "quantity" => 0
                ];
            }
            $_SESSION["cart"][$productId]["quantity"]++;
            $addedMessage = $product["name"] . " added to cart!";
            break;
        }
    }
}

$cartCount = 0;
foreach ($_SESSION["cart"] as $item) {
    $cartCount += $item["quantity"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shoes</title>
    <style>
        body { margin:0; font-family:Arial,sans-serif; background:#fafafa; }
        .topbar{
            width:100%; height:70px; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,.08);
            display:flex; justify-content:space-between; align-items:center; padding:0 25px;
        }
        .logo img{ height:55px; cursor:pointer; }
        .page-title{ font-size:22px; font-weight:700; color:#222; }
        .cart-button{
            display:inline-flex; align-items:center; gap:8px;
            background:#0078ff; color:#fff; padding:8px 18px;
            border-radius:999px; font-size:14px; font-weight:600;
            text-decoration:none;
        }
        .cart-badge{
            background:rgba(255,255,255,.2);
            padding:2px 8px; border-radius:999px; font-size:12px;
        }
        .notification{
            width:fit-content; margin:20px auto; background:#e8fff0;
            padding:10px 20px; border-radius:6px; color:#137d3b;
            border:1px solid #42c779; font-size:14px;
        }
        .product-grid{
            max-width:1200px; margin:30px auto; display:grid;
            grid-template-columns:repeat(4,1fr); gap:22px; padding:0 20px;
        }
        .product-card{
            background:#fff; border-radius:10px; padding:16px;
            box-shadow:0 2px 10px rgba(0,0,0,.05); transition:.2s ease;
        }
        .product-card:hover{
            transform:translateY(-3px); box-shadow:0 6px 18px rgba(0,0,0,.1);
        }
        .product-card img{
            width:100%; height:230px; object-fit:cover; border-radius:8px;
        }
        .product-name{ margin-top:10px; font-size:15px; font-weight:600; color:#222; }
        .price{ color:#007a61; font-weight:700; margin:6px 0 14px; font-size:15px; }
        .add-btn{
            background:#0078ff; color:#fff; border:none; padding:10px 14px;
            border-radius:6px; cursor:pointer; font-size:14px; font-weight:600; width:100%;
        }
        .add-btn:hover{ background:#005fcc; }
        @media(max-width:900px){ .product-grid{ grid-template-columns:repeat(2,1fr); } }
        @media(max-width:600px){ .product-grid{ grid-template-columns:1fr; } }
    </style>
</head>
<body>
<div class="topbar">
    <div class="logo">
        <a href="index.php"><img src="LOGO.AURA (1).png" alt="Aura Sports"></a>
    </div>
    <div class="page-title">Shoes</div>
    <a href="cart.php" class="cart-button">
        Cart <span class="cart-badge"><?php echo $cartCount; ?></span>
    </a>
</div>

<?php if ($addedMessage): ?>
    <div class="notification"><?php echo htmlspecialchars($addedMessage); ?></div>
<?php endif; ?>

<div class="product-grid">
    <?php foreach ($products as $p): ?>
        <div class="product-card">
            <img src="<?php echo $p['image']; ?>" alt="Product">
            <div class="product-name"><?php echo $p['name']; ?></div>
            <div class="price">RM <?php echo number_format($p['price'], 2); ?></div>
            <form method="post">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                <button type="submit" class="add-btn">Add to Cart</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>
