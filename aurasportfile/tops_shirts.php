<?php
session_start();

// kalau user belum login
if (!isset($_SESSION['user_id'])) {
    // redirect ke login page
    header("Location: login.php");
    exit;
}


// Create cart if missing
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Product list
$products = [
    
    ['id' => 1, 'name' => 'Nike Graphic Tee (Grey)',        'price' => 140.95, 'image' => 'topz1.jpg'],
    ['id' => 2, 'name' => 'Nike Pro Dri-Fit Top (Navy)',     'price' => 117.45, 'image' => 'shirt1.jpg'],
    ['id' => 3, 'name' => 'Nike Athletic Dept Tee',          'price' => 129.25, 'image' => 'shirt2.jpg'],
    ['id' => 4, 'name' => 'Nike Court Collared Shirt',       'price' => 164.45, 'image' => 'shirt3.jpg'],

    ['id' => 5, 'name' => 'Nike Grizzlies Beige Jersey',     'price' => 145.70, 'image' => 'shirt4.jpg'],
    ['id' => 6, 'name' => 'Lotto Court Tennis Dress',         'price' => 93.95,  'image' => 'shirt5.jpg'],
    ['id' => 7, 'name' => 'Umbro Classic Graphic Tee',       'price' => 187.95, 'image' => 'shirt6.jpg'],
    ['id' => 8, 'name' => 'Nike Training Quarter-Zip',       'price' => 105.75, 'image' => 'shirt7.jpg'],

];

// Add to cart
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

// Cart count
$cartCount = 0;
foreach ($_SESSION["cart"] as $item) {
    $cartCount += $item["quantity"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tops & Tshirts</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fafafa;
        }

        /* ---------- TOP BAR ---------- */
        .topbar {
            width: 100%;
            background: white;
            height: 70px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 25px;
        }

        .logo img {
            height: 55px;
            cursor: pointer;
        }

        .page-title {
            font-size: 22px;
            font-weight: 700;
            color: #222;
        }

        /* new cart button on top-right */
        .cart-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #0078ff;
            color: #ffffff;
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .cart-badge {
            background: rgba(255,255,255,0.2);
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 12px;
        }

        /* ---------- MESSAGE ---------- */
        .notification {
            width: fit-content;
            margin: 20px auto;
            background: #e8fff0;
            padding: 10px 20px;
            border-radius: 6px;
            color: #137d3b;
            border: 1px solid #42c779;
            font-size: 14px;
        }

        /* ---------- PRODUCT GRID ---------- */
        .product-grid {
            max-width: 1200px;
            margin: 30px auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
            padding: 0 20px;
        }

        .product-card {
            background: white;
            border-radius: 10px;
            padding: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.10);
        }

        .product-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product-name {
            margin-top: 10px;
            font-size: 15px;
            font-weight: 600;
            color: #222;
        }

        .price {
            color: #007a61;
            font-weight: 700;
            margin: 6px 0 14px;
            font-size: 15px;
        }

        .add-btn {
            background: #0078ff;
            color: white;
            border: none;
            padding: 10px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            width: 100%;
        }

        .add-btn:hover {
            background: #005fcc;
        }

        @media (max-width: 900px) {
            .product-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 600px) {
            .product-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

    <!-- TOP BAR WITH LOGO + TITLE + CART -->
    <div class="topbar">

        <!-- LOGO (LEFT) -->
        <div class="logo">
            <a href="index.php">
                <img src="LOGO.AURA (1).png" alt="Aura Sports">
            </a>
        </div>

        <!-- TITLE (CENTER) -->
        <div class="page-title">Tops & Tshirts</div>

        <!-- CART BUTTON (RIGHT) -->
        <a href="cart.php" class="cart-button">
            Cart
            <span class="cart-badge"><?php echo $cartCount; ?></span>
        </a>

    </div>

    <!-- SUCCESS MESSAGE -->
    <?php if ($addedMessage): ?>
        <div class="notification"><?php echo htmlspecialchars($addedMessage); ?></div>
    <?php endif; ?>

    <!-- PRODUCT GRID -->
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
