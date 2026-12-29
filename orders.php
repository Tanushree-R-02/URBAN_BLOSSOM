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
    <title>My Orders - Urban Blossoms</title>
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
                <a href="orders.php">📦</a>
                <a href="account.php">👤</a>
                <a href="reminder.php">📅</a>
            </div>
        </div>
    </header>

    <section class="section">
        <h2>My Orders</h2>

        <?php if (!empty($_SESSION['orders'])) { ?>

            <?php foreach ($_SESSION['orders'] as $order) { ?>

                <div style="border:1px solid #ccc; padding:15px; margin-bottom:20px; background:#fafafa;">

                    <p><strong>Order ID:</strong> <?php echo $order['id']; ?></p>
                    <p><strong>Date:</strong> <?php echo $order['date']; ?></p>

                    <p><strong>Status:</strong>
                        <?php
                        if ($order['status'] == "Processing") {
                            echo "<span style='color:orange;'>Processing</span>";
                        } elseif ($order['status'] == "Delivered") {
                            echo "<span style='color:green;'>Delivered</span>";
                        } else {
                            echo $order['status'];
                        }
                        ?>
                    </p>

                    <table border="1" width="100%" cellpadding="8">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>

                        <?php foreach ($order['items'] as $item) {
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

                    <h4>Total Paid: ₹<?php echo $order['total']; ?></h4>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>You have not placed any orders yet.</p>
            <a href="index.php">
                <button>Shop Now</button>
            </a>

        <?php } ?>

    </section>

    <footer>
        <p>© 2026 Urban Blossoms | All Rights Reserved</p>
    </footer>

</body>

</html>