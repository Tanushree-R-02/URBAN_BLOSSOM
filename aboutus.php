<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Urban Blossom - About Us</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f9d5ec, #d0f0ff);
        }

        /* Header */
        header {
            background: linear-gradient(90deg, #ff4da6, #ff9966);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .logo a {
            color: white;
            text-decoration: none;
        }

        /* Navigation Icons */
        .icons {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .icons a {
            font-size: 22px;
            text-decoration: none;
            color: white;
            transition: transform 0.2s;
        }

        .icons a:hover {
            transform: scale(1.2);
        }

        /* Main Section */
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        h1 {
            text-align: center;
            color: #ff4da6;
            margin-bottom: 30px;
        }

        h3 {
            color: #ff6600;
            margin-top: 25px;
        }

        p {
            line-height: 1.8;
            color: #444;
        }

        /* Highlight Box */
        .highlight {
            background: linear-gradient(135deg, #ffe6f2, #e6f7ff);
            padding: 20px;
            border-left: 6px solid #ff4da6;
            border-radius: 12px;
            margin-top: 20px;
            line-height: 1.8;
            color: #444;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 15px;
            background: #ff4da6;
            color: white;
            margin-top: 40px;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            header {
                padding: 20px;
                flex-direction: column;
            }

            .icons {
                justify-content: center;
                gap: 18px;
            }

            .container {
                margin: 20px;
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header>

        <div class="logo">
            <a href="index.php">URBAN BLOSSOM</a>
        </div>

        <div class="icons">
            <a href="index.php" title="Home">🏠</a>
            <a href="wishlist.php" title="Wishlist">❤</a>
            <a href="cart.php" title="Cart">🛒</a>
            <a href="account.php" title="Logout">👤</a>
            <a href="reminder.php" title="Reminders">📅</a>
        </div>

    </header>

    <!-- Main About Us Section -->
    <div class="container">

        <h1>About Us</h1>

        <p><strong>Urban Blossom - The Flower Experts</strong></p>

        <p>
            A legacy brand founded in 2025, Urban Blossom is the world's leading
            floral gifting and décor brand with a broad network of floral designers.
        </p>

        <p>
            Urban Blossom India was launched in 2026 under visionary leadership,
            bringing a premium floral lifestyle experience that blends décor,
            design and gifting with excellence.
        </p>

        <div class="highlight">
            Being India's first luxury floral brand, we overcame challenges in
            supply chain and quality by working with 200+ growers and building
            a seamless system to deliver freshness and beauty.
        </div>

        <h3>Mission Statement</h3>

        <p>
            To blend handcrafted floral brilliance and state-of-the-art technology
            to support life's most sentimental moments with floral magnificence.
        </p>

        <h3>Vision Statement</h3>

        <p>
            To be the leading and most trusted flower gifting company in India
            with top-notch service.
        </p>

    </div>

    <!-- Footer -->
    <footer>
        © 2026 Urban Blossom | Designed with ❤️
    </footer>

</body>

</html>