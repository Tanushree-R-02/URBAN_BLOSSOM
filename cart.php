<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Remove item from cart
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Cart - Urban Blossoms</title>
    <link rel="stylesheet" href="css/home.css">
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <div class="nav-container">
            <div class="logo">URBAN BLOSSOMS</div>

            <div class="icons">
                <a href="index.php">🏠</a>
                <a href="wishlist.php">❤</a>
                <a href="cart.php">🛒</a>
                <a href="account.php">👤</a>
                <a href="reminder.php">📅</a>
            </div>
        </div>
    </header>

    <section class="section">
        <h2>Your Cart</h2>

        <?php
        $total = 0;

        if (!empty($_SESSION['cart'])) {

            foreach ($_SESSION['cart'] as $key => $item) {

                echo "<div class='product-card'>";
                echo "<h4>" . $item['name'] . "</h4>";
                echo "<p>₹" . $item['price'] . "</p>";
                echo "<a href='cart.php?remove=$key' style='color:red;'>Remove</a>";
                echo "</div>";

                $total += $item['price'];
            }

            echo "<h3>Total Amount: ₹$total</h3>";

            echo "<br>";
            echo "<a href='checkout.php'>
            <button style='padding:10px 20px;'>Proceed to Checkout</button>
          </a>";
        } else {
            echo "<p>Your cart is empty.</p>";
        }
        ?>

    </section>

    <footer>
        <p>© 2026 Urban Blossoms | All Rights Reserved</p>
    </footer>

</body>

</html>