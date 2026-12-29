<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$total = 0;

foreach ($_SESSION['cart'] as $item) {
    $qty = isset($item['qty']) ? $item['qty'] : 1;
    $total += $item['price'] * $qty;
}

/* PLACE ORDER */
if (isset($_POST['place_order']) && !empty($_SESSION['cart'])) {

    if (!isset($_SESSION['orders'])) {
        $_SESSION['orders'] = [];
    }

    $order = [
        'id' => uniqid(),
        'items' => $_SESSION['cart'],
        'total' => $total,
        'date' => date("d-m-Y H:i"),
        'status' => "Processing"
    ];

    $_SESSION['orders'][] = $order;

    // Clear cart
    $_SESSION['cart'] = [];

    // IMPORTANT: Redirect to avoid duplicate orders
    header("Location: orders.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Checkout - Urban Blossoms</title>
    <link rel="stylesheet" href="css/home.css">
</head>

<body>

    <header>
        <div class="nav-container">
            <div class="logo">URBAN BLOSSOMS</div>
            <div class="icons">
                <a href="index.php">🏠</a>
                <a href="wishlist.php">❤</a>
                <a href="cart.php">🛒</a>
                <a href="orders.php">📦</a>
                <a href="account.php">👤</a>
            </div>
        </div>
    </header>

    <section class="section">
        <h2>Checkout</h2>

        <?php if (!empty($_SESSION['cart'])) { ?>

            <h3>Order Summary</h3>

            <table border="1" width="100%" cellpadding="8">
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>

                <?php foreach ($_SESSION['cart'] as $item) {
                    $qty = isset($item['qty']) ? $item['qty'] : 1;
                    $subtotal = $item['price'] * $qty;
                ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td>₹<?php echo $item['price']; ?></td>
                        <td><?php echo $qty; ?></td>
                        <td>₹<?php echo $subtotal; ?></td>
                    </tr>
                <?php } ?>

            </table>

            <h3>Total Amount: ₹<?php echo $total; ?></h3>

            <br>

            <form method="POST">
                <button type="submit" name="place_order">
                    Place Order
                </button>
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