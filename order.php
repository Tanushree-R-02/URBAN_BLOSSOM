<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Remove item
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
}

// Update quantity
if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $key => $quantity) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$key]);
        } else {
            $_SESSION['cart'][$key]['qty'] = $quantity;
        }
    }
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
                <a href="logout.php">👤</a>
                <a href="reminder.php">📅</a>
            </div>
        </div>
    </header>

    <section class="section">
        <h2>Your Shopping Cart</h2>

        <?php if (!empty($_SESSION['cart'])) { ?>

            <form method="POST">

                <table border="1" cellpadding="10" cellspacing="0" width="100%">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Remove</th>
                    </tr>

                    <?php
                    $total = 0;

                    foreach ($_SESSION['cart'] as $key => $item) {

                        // If qty not set, default 1
                        if (!isset($item['qty'])) {
                            $_SESSION['cart'][$key]['qty'] = 1;
                        }

                        $qty = $_SESSION['cart'][$key]['qty'];
                        $subtotal = $item['price'] * $qty;
                        $total += $subtotal;
                    ?>

                        <tr>
                            <td><?php echo $item['name']; ?></td>
                            <td>₹<?php echo $item['price']; ?></td>
                            <td>
                                <input type="number" name="qty[<?php echo $key; ?>]"
                                    value="<?php echo $qty; ?>" min="1" style="width:60px;">
                            </td>
                            <td>₹<?php echo $subtotal; ?></td>
                            <td>
                                <a href="cart.php?remove=<?php echo $key; ?>" style="color:red;">Remove</a>
                            </td>
                        </tr>

                    <?php } ?>

                </table>

                <br>

                <h3>Total Amount: ₹<?php echo $total; ?></h3>

                <br>

                <button type="submit" name="update">Update Cart</button>

                <a href="order.php">
                    <button type="button">Proceed to Order</button>
                </a>

            </form>

        <?php } else { ?>

            <p>Your cart is empty 🛒</p>
            <a href="index.php">
                <button>Continue Shopping</button>
            </a>

        <?php } ?>

    </section>

    <footer>
        <p>© 2026 Urban Blossoms | All Rights Reserved</p>
    </footer>

</body>

</html>