<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Initialize wishlist
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// Products array
$products = [
    ["Rose Bouquet", 999, "image1.png", "A beautiful red rose bouquet, perfect for anniversaries."],
    ["Pink Lily Bouquet", 999, "image2.png", "Elegant pink lilies to brighten any room."],
    ["Orange Lily Bouquet", 999, "image3.png", "Fresh orange lilies for special occasions."],
    ["Bell Flower Bouquet", 999, "image4.png", "Delicate bell flowers arranged beautifully."],
    ["White Lily Bouquet", 999, "image5.png", "Pure white lilies for elegance and grace."],
    ["Pink Orchid Bouquet", 999, "image6.png", "Bright pink orchids to impress anyone."],
    ["Lily & Orchid Bouquet", 999, "image7.png", "A mix of lilies and orchids for beauty."],
    ["Sunflower & Roses Bouquet", 999, "image8.png", "Sunny sunflowers with classic roses."]
];

// Add to Cart
if (isset($_POST['add_to_cart'])) {

    $name = trim($_POST['name']);
    $base_price = (int)$_POST['price'];
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    $custom_message = trim($_POST['custom_message'] ?? '');
    $urgent = isset($_POST['urgent']) ? 200 : 0;

    $message_cost = !empty($custom_message) ? strlen($custom_message) * 5 : 0;

    $final_price = $base_price + $message_cost + $urgent;
    $total = $final_price * $qty;

    $_SESSION['cart'][] = [
        'name' => $name,
        'price' => $final_price,
        'qty' => $qty,
        'total' => $total,
        'custom_message' => $custom_message,
        'urgent' => $urgent
    ];

    header("Location: cart.php");
    exit();
}

// Add to Wishlist
if (isset($_POST['add_to_wishlist'])) {

    $name = trim($_POST['wishlist_name']);

    $alreadyAdded = false;

    foreach ($_SESSION['wishlist'] as $item) {
        if ($item['name'] === $name) {
            $alreadyAdded = true;
            break;
        }
    }

    if (!$alreadyAdded) {
        $_SESSION['wishlist'][] = [
            'name' => $name,
            'price' => (int)$_POST['wishlist_price'],
            'image' => basename($_POST['wishlist_image'])
        ];
    }

    header("Location: products.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>All Products - Urban Blossoms</title>

    <link rel="stylesheet" href="css/home.css">

    <style>
        body {
            font-family: Arial;
        }

        .product-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .product-card {
            background: #fff;
            padding: 20px;
            width: 280px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background: #c084c6;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #a35aa9;
        }

        .wishlist-btn {
            background: #e85b83;
            margin-bottom: 15px;
        }

        .wishlist-btn:hover {
            background: #c83d68;
        }

        .wishlist-btn:disabled {
            background: #999;
            cursor: not-allowed;
        }

        .reviews-link {
            display: inline-block;
            margin-top: 15px;
            color: #a35aa9;
            text-decoration: none;
            font-weight: bold;
        }

        .reviews-link:hover {
            text-decoration: underline;
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->

    <header>

        <div class="nav-container">

            <div class="logo">URBAN BLOSSOMS</div>

            <div class="search-bar">

                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search flowers..."
                    onkeyup="searchProducts()">

            </div>

            <div class="icons">

                <a href="index.php" title="Home">🏠</a>
                <a href="wishlist.php" title="Wishlist">❤</a>
                <a href="products.php" title="Products">🛍</a>
                <a href="cart.php" title="Cart">🛒</a>
                <a href="orders.php" title="Orders">📦</a>
                <a href="account.php" title="Account">👤</a>
                <a href="reminder.php" title="Reminder">📅</a>
                <a href="review.php" title="Customer Reviews">⭐</a>

            </div>

        </div>

    </header>


    <!-- PRODUCTS SECTION -->

    <section class="section">

        <h2>All Products</h2>

        <div class="product-row">

            <?php foreach ($products as $p):

                $productName = trim($p[0]);

                $isWishlisted = false;

                foreach ($_SESSION['wishlist'] as $item) {

                    if ($item['name'] === $productName) {
                        $isWishlisted = true;
                        break;
                    }
                }

            ?>

                <div class="product-card">

                    <!-- PRODUCT IMAGE -->

                    <img
                        src="images/<?php echo htmlspecialchars($p[2]); ?>"
                        alt="<?php echo htmlspecialchars($productName); ?>">

                    <!-- PRODUCT DETAILS -->

                    <h4><?php echo htmlspecialchars($productName); ?></h4>

                    <p><?php echo htmlspecialchars($p[3]); ?></p>

                    <p>
                        Base Price: ₹<?php echo $p[1]; ?>
                    </p>


                    <!-- ADD TO WISHLIST -->

                    <form method="POST">

                        <input
                            type="hidden"
                            name="wishlist_name"
                            value="<?php echo htmlspecialchars($productName); ?>">

                        <input
                            type="hidden"
                            name="wishlist_price"
                            value="<?php echo $p[1]; ?>">

                        <input
                            type="hidden"
                            name="wishlist_image"
                            value="<?php echo htmlspecialchars($p[2]); ?>">

                        <button
                            type="submit"
                            name="add_to_wishlist"
                            class="wishlist-btn"
                            <?php echo $isWishlisted ? 'disabled' : ''; ?>>

                            <?php echo $isWishlisted ? '♥ Added to Wishlist' : '♡ Add to Wishlist'; ?>

                        </button>

                    </form>


                    <!-- ADD TO CART -->

                    <form method="POST">

                        <input
                            type="hidden"
                            name="name"
                            value="<?php echo htmlspecialchars($productName); ?>">

                        <input
                            type="hidden"
                            name="price"
                            value="<?php echo $p[1]; ?>">

                        <label>Quantity:</label>

                        <input
                            type="number"
                            name="qty"
                            value="1"
                            min="1"
                            required>

                        <label>Custom Message (₹5 per character):</label>

                        <textarea
                            name="custom_message"
                            rows="2"
                            placeholder="Optional"></textarea>

                        <label>
                            <input
                                type="checkbox"
                                name="urgent"
                                value="200">
                            Urgent Delivery (+₹200)
                        </label>

                        <button type="submit" name="add_to_cart">
                            Add to Cart
                        </button>

                    </form>


                    <!-- VIEW REVIEWS -->

                    <a href="review.php" class="reviews-link">
                        ⭐ View Customer Reviews
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- SEARCH SCRIPT -->

    <script>
        function searchProducts() {

            let input = document
                .getElementById("searchInput")
                .value.toLowerCase();

            let cards = document.getElementsByClassName("product-card");

            Array.from(cards).forEach(card => {

                let productName = card
                    .getElementsByTagName("h4")[0]
                    .innerText.toLowerCase();

                card.style.display =
                    productName.includes(input) ? "block" : "none";

            });

        }
    </script>

</body>

</html>