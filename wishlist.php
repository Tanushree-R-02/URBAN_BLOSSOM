<?php

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Initialize wishlist
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// Remove item from wishlist
if (isset($_POST['remove_wishlist'])) {

    $name = trim($_POST['remove_name']);

    $_SESSION['wishlist'] = array_values(
        array_filter(
            $_SESSION['wishlist'],
            function ($item) use ($name) {
                return $item['name'] !== $name;
            }
        )
    );

    header("Location: wishlist.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>My Wishlist - Urban Blossoms</title>

    <link rel="stylesheet" href="css/home.css">

    <style>
        body {
            font-family: Arial;
        }

        .wishlist-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 30px;
        }

        .wishlist-card {
            width: 250px;
            padding: 20px;
            text-align: center;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px #ddd;
        }

        .wishlist-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }

        button {
            background: #c084c6;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #a35aa9;
        }

        .empty-message {
            text-align: center;
            width: 100%;
            padding: 40px;
        }

        .shop-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #c084c6;
            color: white;
            text-decoration: none;
            border-radius: 20px;
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->

    <header>

        <div class="nav-container">

            <div class="logo">URBAN BLOSSOMS</div>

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


    <!-- WISHLIST -->

    <section class="section">

        <h2 style="text-align:center;">
            My Wishlist ❤
        </h2>

        <div class="wishlist-container">

            <?php if (empty($_SESSION['wishlist'])): ?>

                <div class="empty-message">

                    <h3>Your wishlist is empty!</h3>

                    <p>Explore our beautiful bouquets and save your favourites.</p>

                    <a href="products.php" class="shop-btn">
                        Browse Products
                    </a>

                </div>

            <?php else: ?>

                <?php foreach ($_SESSION['wishlist'] as $item): ?>

                    <div class="wishlist-card">

                        <img
                            src="images/<?php echo htmlspecialchars(basename($item['image'])); ?>"
                            alt="<?php echo htmlspecialchars($item['name']); ?>">

                        <h3>
                            <?php echo htmlspecialchars($item['name']); ?>
                        </h3>

                        <p>
                            ₹<?php echo htmlspecialchars((string)$item['price']); ?>
                        </p>

                        <form method="POST">

                            <input
                                type="hidden"
                                name="remove_name"
                                value="<?php echo htmlspecialchars($item['name']); ?>">

                            <button
                                type="submit"
                                name="remove_wishlist">
                                Remove from Wishlist
                            </button>

                        </form>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </section>

</body>

</html>