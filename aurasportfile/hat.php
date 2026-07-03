<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hat & Visors</title>
    <link rel="stylesheet" href="style hat.css">
</head>
<body>

<header class="navbar">
    <div class="nav-left">
        <a href="index.php" class="logo-link">
            <img src="LOGO.AURA (1).png" alt="Logo" class="small-logo">
        </a>
    </div>
    
    <div class="nav-center-men">
        <a href="#">Hat & Visors</a>
    </div>
</header>

<main class="main-content">
    <img src="threemen2.jpg" alt="Banner" class="main-banner-image">

    <div class="promo-text">
        <h1>ENGINEERED FOR VICTORY</h1>
    </div>
</main>

<section class="product-grid">

<div class="product-container">

    <!-- PRODUCT 1 -->
    <div class="product-card">
        <div class="product-image-area">
            <img src="topi1.png" class="product-image">
        </div>
        <div class="product-details">
            <p class="current-price">RM55.65</p>
            <p class="original-price">RM159.00 Original price -60%</p>
            <h3 class="product-name">Climacool Visor</h3>
            <p class="category">Adidas</p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_name" value="Climacool Visor">
                <input type="hidden" name="price" value="55.65">
                <button type="submit" class="btn-add">Add to Cart</button>
            </form>
        </div>
    </div>

    <!-- PRODUCT 2 -->
    <div class="product-card">
        <div class="product-image-area">
            <img src="topi2.png" class="product-image">
        </div>
        <div class="product-details">
            <p class="current-price">RM85.30</p>
            <p class="original-price">RM107.00 Original price -20%</p>
            <h3 class="product-name">Tour Visor</h3>
            <p class="category">Adidas</p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_name" value="Tour Visor">
                <input type="hidden" name="price" value="85.30">
                <button type="submit" class="btn-add">Add to Cart</button>
            </form>
        </div>
    </div>

    <!-- PRODUCT 3 -->
    <div class="product-card">
        <div class="product-image-area">
            <img src="topi3.png" class="product-image">
        </div>
        <div class="product-details">
            <p class="current-price">RM49.50</p>
            <p class="original-price">RM99.00 Original price -50%</p>
            <h3 class="product-name">3-Stripes New Logo Baseball</h3>
            <p class="category">Adidas</p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_name" value="3-Stripes New Logo Baseball">
                <input type="hidden" name="price" value="49.50">
                <button type="submit" class="btn-add">Add to Cart</button>
            </form>
        </div>
    </div>

    <!-- PRODUCT 4 -->
    <div class="product-card">
        <div class="product-image-area">
            <img src="topi4.png" class="product-image">
        </div>
        <div class="product-details">
            <p class="current-price">RM53.40</p>
            <p class="original-price">RM89.00 Original price -40%</p>
            <h3 class="product-name">Dri-FIT ADV Fly</h3>
            <p class="category">Nike</p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_name" value="Dri-FIT ADV Fly">
                <input type="hidden" name="price" value="53.40">
                <button type="submit" class="btn-add">Add to Cart</button>
            </form>
        </div>
    </div>

    <!-- PRODUCT 5 -->
    <div class="product-card">
        <div class="product-image-area">
            <img src="topi5.png" class="product-image">
        </div>
        <div class="product-details">
            <p class="current-price">RM50.20</p>
            <p class="original-price">RM77.34 Original price -30%</p>
            <h3 class="product-name">Dri-FIT ACE Swoosh Visor</h3>
            <p class="category">Nike</p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_name" value="Dri-FIT ACE Swoosh Visor">
                <input type="hidden" name="price" value="50.20">
                <button type="submit" class="btn-add">Add to Cart</button>
            </form>
        </div>
    </div>

    <!-- PRODUCT 6 -->
    <div class="product-card">
        <div class="product-image-area">
            <img src="topi6.png" class="product-image">
        </div>
        <div class="product-details">
            <p class="current-price">RM81.00</p>
            <p class="original-price">RM135.00 Original price -40%</p>
            <h3 class="product-name">Royal Blue Visor</h3>
            <p class="category">Nike</p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_name" value="Royal Blue Visor">
                <input type="hidden" name="price" value="81.00">
                <button type="submit" class="btn-add">Add to Cart</button>
            </form>
        </div>
    </div>

    <!-- PRODUCT 7 -->
    <div class="product-card">
        <div class="product-image-area">
            <img src="topi7.png" class="product-image">
        </div>
        <div class="product-details">
            <p class="current-price">RM40.00</p>
            <h3 class="product-name">Tennis Cap</h3>
            <p class="category">Lotto</p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_name" value="Tennis Cap">
                <input type="hidden" name="price" value="40.00">
                <button type="submit" class="btn-add">Add to Cart</button>
            </form>
        </div>
    </div>

    <!-- PRODUCT 8 -->
    <div class="product-card">
        <div class="product-image-area">
            <img src="topi8.png" class="product-image">
        </div>
        <div class="product-details">
            <p class="current-price">RM47.00</p>
            <p class="original-price">RM59.00 Original price -20%</p>
            <h3 class="product-name">Vintage Lotto Snapback Racing Hat</h3>
            <p class="category">Lotto</p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_name" value="Vintage Lotto Snapback Racing Hat">
                <input type="hidden" name="price" value="47.00">
                <button type="submit" class="btn-add">Add to Cart</button>
            </form>
        </div>
    </div>
</div>

</section>

</body>
</html>