<?php
$slides = [
    "gambar 5.jpg",
    "gambar7.jpg",
    "gambar8.jpg",
    "gambar6.jpg"
];

$currentSlide = isset($_GET['slide']) ? (int)$_GET['slide'] : 0;
if ($currentSlide < 0) $currentSlide = 0;
if ($currentSlide >= count($slides)) $currentSlide = count($slides) - 1;

// Previous & next slide index
$prevSlide = ($currentSlide == 0) ? count($slides) - 1 : $currentSlide - 1;
$nextSlide = ($currentSlide == count($slides) - 1) ? 0 : $currentSlide + 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Aura Sports</title>
    <link rel="stylesheet" href="style_index.css">
</head>

<body>
<nav class="navbar">

    <!-- LOGO LEFT -->
    <div class="logo">
        <a href="index.php"><img src="LOGO.AURA (1).png" alt="LOGO"></a>
    </div>

    <!-- CENTER NAVIGATION -->
    <div class="nav-center">
        <a href="promopage.html">Promo</a>
        <a href="newarrival.html">New Arrival</a>
		<a href="men.html">Men</a>
        <a href="women.html">Women</a>
    </div>

    <!-- CART BUTTON RIGHT -->
    <div class="nav-right">
    <a href="cart.php" class="cart-link">
        <img src="cart.jpg" alt="cart" class= "cart-icon">
    </a>
</div>

</nav>
<section class="banner-slider">
    <div class="slider-manual">

        
        <img src="<?php echo $slides[$currentSlide]; ?>" class="manual-slide-img" alt="Banner">
		
        <a class="arrow left" href="index.php?slide=<?php echo $prevSlide; ?>">❮</a>

        <a class="arrow right" href="index.php?slide=<?php echo $nextSlide; ?>">❯</a>
		
        <div class="dots">
            <?php foreach ($slides as $index => $image): ?>
                <a href="index.php?slide=<?php echo $index; ?>" 
                   class="dot <?php echo ($index === $currentSlide) ? 'active' : ''; ?>">
                </a>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<section class="brands">
    <h2>Brands</h2>

    <div class="brand-container">
        <a href="https://www.adidas.com" class="brand-box" target="_blank">
            <img src="adidas.png" alt="">
        </a>

        <a href="https://www.nike.com/my/" class="brand-box" target="_blank">
            <img src="nike.png" alt="">
        </a>

        <a href="https://lottosport.com/" class="brand-box" target="_blank">
            <img src="lotto.png" alt="">
        </a>

        <a href="https://www.umbro.com/en/" class="brand-box" target="_blank">
            <img src="umbro.png" alt="">
        </a>
    </div>
</section>

<section class="what-we-selling">
    <h2>What We're Selling</h2>

    <div class="categories-grid">

        <a href="shoes.php" class="category-card">
            <div class="category-content">
                <div class="category-image">
                    <img src="kasut.jpg" alt="Shoes">
                </div>
                <h3>SHOES</h3>
            </div>
        </a>

        <a href="tops_shirts.php" class="category-card">
            <div class="category-content">
                <div class="category-image">
                    <img src="baju.jpg" alt="Tops & Tshirts">
                </div>
                <h3>TOPS & TSHIRTS</h3>
            </div>
        </a>

        <a href="trousers_shorts.php" class="category-card">
            <div class="category-content">
                <div class="category-image">
                    <img src="seluar.jpg" alt="Trousers & Shorts">
                </div>
                <h3>TROUSERS & SHORTS</h3>
            </div>
        </a>

        <a href="bags.php" class="category-card">
            <div class="category-content">
                <div class="category-image">
                    <img src="bag.jpg" alt="Bags">
                </div>
                <h3>BAGS</h3>
            </div>
        </a>

        <a href="socks.php" class="category-card">
            <div class="category-content">
                <div class="category-image">
                    <img src="stokin.jpg" alt="Socks">
                </div>
                <h3>SOCKS</h3>
            </div>
        </a>

        <a href="hats_visors.php" class="category-card">
            <div class="category-content">
                <div class="category-image">
                    <img src="topi.jpg" alt="Hats & Visors">
                </div>
                <h3>HATS & VISORS</h3>
            </div>
        </a>

    </div>
</section>
	
<footer class="footer">
    <div class="footer-container">

        <div class="footer-box">
            <h3>ABOUT US</h3>
            <p>Aura Sport is dedicated to providing high-quality athletic attire to help you perform at your best.</p>
        </div>

        <div class="footer-box">
            <h3>CONTACT INFO</h3>
            <p>📞 +03 0567-890</p>
            <p>✉ contact@aurasport.com</p>
            <p>📍 123 Sport Avenue, Fitness City</p>
        </div>

        <div class="footer-box">
            <h3>FOLLOW US</h3>
            <div class="social">
                <img src="fb.jpg" alt="">
                <img src="ig.jpg" alt="">
                <img src="wsss.jpg" alt="">
                <img src="x.jpg" alt="">
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        © 2025 Aura Sports. All Rights Reserved.
    </div>
</footer>

</body>
</html>
