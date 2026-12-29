<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Urban Blossoms</title>
    <link rel="stylesheet" href="css/home.css">
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <div class="nav-container">
            <div class="logo">URBAN BLOSSOMS</div>

            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Search flowers..." onkeyup="searchProducts()">
            </div>

            <div class="icons">
                <a href="index.php">🏠</a>
                <a href="wishlist.php">❤</a>
                <a href="products.php">🛍</a>
                <a href="cart.php">🛒</a>
                <a href="orders.php">📦</a>
                <a href="account.php">👤</a>
                <a href="reminder.php">📅</a>
            </div>
        </div>
    </header>

    <!-- BANNER -->
    <section class="banner">
        <img src="ban2.png" style="width:100%;height:auto;">
    </section>

    <!-- RECOMMENDED -->
    <section class="section">
        <div class="section-header">
            <h2>
                Recommended For You
                <a href="products.php" style="float:right;text-decoration:none;">See All</a>
            </h2>
        </div>

        <div class="product-row">
            <?php
            $featured = [
                ["Rose Bouquet", "999", "image1.png"],
                ["Pink Lily Bouquet", "999", "image2.png"],
                ["Orange Lily Bouquet", "999", "image3.png"],
                ["Bell Flower Bouquet", "999", "image4.png"]
            ];

            foreach ($featured as $f) {
            ?>
                <div class="product-card">
                    <img src="images/<?php echo $f[2]; ?>">
                    <h4><?php echo $f[0]; ?></h4>
                    <p>₹<?php echo $f[1]; ?></p>
                    <a href="products.php">
                        <button type="button">Shop Now</button>
                    </a>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- NEW ARRIVALS -->
    <section class="section">
        <h2>
            New Arrivals
            <a href="products.php" style="float:right;text-decoration:none;">See All</a>
        </h2>

        <div class="product-row">
            <?php
            $products = [
                ["White Lily Bouquet", "999", "image5.png"],
                ["Pink Orchid Bouquet", "999", "image6.png"],
                ["Lily & Orchid Bouquet", "999", "image7.png"],
                ["Sunflower & Roses Bouquet", "999", "image8.png"]
            ];

            foreach ($products as $p) {
            ?>
                <div class="product-card">
                    <img src="images/<?php echo $p[2]; ?>">
                    <h4><?php echo $p[0]; ?></h4>
                    <p>₹<?php echo $p[1]; ?></p>
                    <a href="products.php">
                        <button type="button">Shop Now</button>
                    </a>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- CUSTOMER STORIES -->
    <section class="section gray">
        <h2>
            Customer Stories
            <a href="review.php" style="float:right;text-decoration:none;">See All</a>
        </h2>

        <div class="review-grid">
            <div class="review-card">
                <p>⭐⭐⭐⭐⭐</p>
                <p>"Beautiful flowers and fast delivery!"</p>
                <h5>- Priya</h5>
            </div>

            <div class="review-card">
                <p>⭐⭐⭐⭐</p>
                <p>"Very fresh and nicely packed."</p>
                <h5>- Anjali</h5>
            </div>
        </div>
    </section>

    <!-- BLOG -->
    <section class="section">
        <h2>Our Blog</h2>

        <div class="blog-row">
            <div class="blog-card">
                <img src="roses.png" alt="Flower Bouquet">
                <h4>Top 10 Stunning Flowers To Gift Your Loved Ones</h4>
                <a href="blog1.php">Keep Reading</a>
            </div>

            <div class="blog-card">
                <img src="images/image6.png" alt="Flower Bouquet">
                <h4>How to Preserve a Flower Bouquet: Keep Your Memories Fresh</h4>
                <a href="blog2.php">Keep Reading</a>
            </div>
        </div>
    </section>

    <!-- SOCIAL -->
    <section class="social-section">
        <h3>Follow Us On</h3>

        <a href="https://www.facebook.com" target="_blank" style="text-decoration: none;">
            <img src="images/facebook.png" width="60">
        </a>

        <a href="https://www.instagram.com" target="_blank" style="text-decoration: none;">
            <img src="images/insta.jpg" width="60">
        </a>

        <a href="https://www.linkedin.com" target="_blank">
            <img src="images/in.jpg" width="60">
        </a>
    </section>

    <!-- FOOTER LINKS -->
    <section class="footer-links">
        <a href="aboutus.php">About Us</a>
        <a href="contact.php">Contact Us</a>
        <a href="term.php">Terms</a>
        <a href="privacy.php">Privacy Policy</a>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="logo"><a href="#" style="float:left;text-decoration:none;color:white;">URBAN BLOSSOMS</a><a href="#" style="float:right;text-decoration:none;color:white;">9086895655</a></div>

        <p>© 2026 Urban Blossoms | All Rights Reserved</p>
    </footer>

    <!-- SEARCH SCRIPT -->
    <script>
        function searchProducts() {
            let input = document.getElementById("searchInput").value.toLowerCase();
            let products = document.getElementsByClassName("product-card");

            for (let i = 0; i < products.length; i++) {
                let productName = products[i].getElementsByTagName("h4")[0].innerText.toLowerCase();

                if (productName.includes(input)) {
                    products[i].style.display = "block";
                } else {
                    products[i].style.display = "none";
                }
            }
        }
    </script>

</body>

</html>