<?php
session_start();

// create cart array if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// products list – edit names/prices/images if you want
$products = [
    ['id' => 1, 'name' => 'White Cotton Shirt',   'price' => 29.99, 'image' => 'topz1.jpg'],
    ['id' => 2, 'name' => 'Black Oversized Tee',  'price' => 24.99, 'image' => 'topz2.jpg'],
    ['id' => 3, 'name' => 'Striped Casual Top',   'price' => 27.50, 'image' => 'topz3.jpg'],
    ['id' => 4, 'name' => 'Denim Shirt',          'price' => 34.99, 'image' => 'topz4.jpg'],
    ['id' => 5, 'name' => 'Beige Linen Top',      'price' => 31.00, 'image' => 'topz5.jpg'],
    ['id' => 6, 'name' => 'Graphic Tee',          'price' => 19.99, 'image' => 'topz6.jpg'],
    ['id' => 7, 'name' => 'Formal Slim Shirt',    'price' => 39.99, 'image' => 'topz7.jpg'],
    ['id' => 8, 'name' => 'Pastel Crop Top',      'price' => 22.50, 'image' => 'topz8.jpg'],
];

$addedMessage = '';

// when Add to Cart is pressed
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $productId = (int) $_POST['product_id'];

    foreach ($products as $product) {
        if ($product['id'] === $productId) {
            if (!isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId] = [
                    'name'     => $product['name'],
                    'price'    => $product['price'],
                    'quantity' => 0
                ];
            }
            $_SESSION['cart'][$productId]['quantity']++;
            $addedMessage = $product['name'] . ' has been added to your cart.';
            break;
        }
    }
}

// cart count for badge in top-right
$cartCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $cartCount += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Aura Sports – Tops & Shirts</title>
    <!-- reuse your main style file -->
    <link rel="stylesheet" href="style_index.css">

    <!-- page-specific styles -->
    <style>
        body {
            background-color: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        /* top navbar cart badge */
        .cart-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .cart-count-badge {
            position: absolute;
            top: -6px;
            right: -10px;
            background: #0ea5e9;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 999px;
        }

        main {
            max-width: 1200px;
            margin: 20px auto 40px;
            padding: 0 20px 40px;
        }

        .page-title {
            text-align: center;
            margin: 20px 0 10px;
            color: #111827;
        }

        .page-subtitle {
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .alert {
            max-width: 1200px;
            margin: 10px auto 0;
            padding: 10px 15px;
            background-color: #ecfdf5;
            border: 1px solid #34d399;
            color: #166534;
            border-radius: 6px;
            font-size: 14px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .product-card {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 14px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            border: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .product-card img {
            width: 100%;
            height: auto;
            max-height: 230px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .product-name {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 4px;
        }

        .price {
            font-size: 14px;
            font-weight: 600;
            color: #0f766e;
            margin-bottom: 10px;
        }

        .add-to-cart-btn {
            background-color: #0ea5e9;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .add-to-cart-btn:hover {
            background-color: #0284c7;
        }

        @media (max-width: 992px) {
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- same navbar structure as your homepage -->
    <nav class="navbar">
        <div class="logo">
            <a href="index.html">
                <img src="LOGO.AURA (1).png" alt="LOGO">
            </a>
        </div>

        <div class="nav-center">
            <nav>
                <ul>
                    <a href="promo.php">Promo</a>
                    <a href="newarrival.php">New Arrival</a>
                    <a href="man.php">Men</a>
                    <a href="women.php">Women</a>
                </ul>
            </nav>
        </div>

        <div class="nav-right">
            <a href="cart.php" class="cart-link">
                <img src="cart_photo-removebg-preview.png" width="45" height="40" alt="Cart">
                <span class="cart-count-badge"><?php echo $cartCount; ?></span>
            </a>
        </div>
    </nav>

    <?php if (!empty($addedMessage)) : ?>
        <div class="alert">
            <?php echo htmlspecialchars($addedMessage); ?>
        </div>
    <?php endif; ?>

    <main>
        <h1 class="page-title">Tops & Shirts</h1>
        <p class="page-subtitle">Explore our latest collection of performance tops and everyday tees.</p>

        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <img
                        src="<?php echo htmlspecialchars($product['image']); ?>"
                        width="800"
                        height="800"
                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                    >
                    <div class="product-name">
                        <?php echo htmlspecialchars($product['name']); ?>
                    </div>
                    <div class="price">
                        $<?php echo number_format($product['price'], 2); ?>
                    </div>

                    <form method="post" action="tops_shirts.php">
                        <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                        <button type="submit" class="add-to-cart-btn">
                            Add to Cart
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

</body>
</html>
