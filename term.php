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
    <title>Terms and Policies - Urban Blossom</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #d9a7c7, #fffcdc);
        }

        .container {
            width: 70%;
            margin: 50px auto;
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #6a1b9a;
        }

        h1 {
            text-align: center;
            color: #4a148c;
            margin-bottom: 20px;
        }

        h2 {
            color: #8e24aa;
        }

        p {
            line-height: 1.6;
            color: #444;
        }

        ol li {
            margin-bottom: 15px;
            line-height: 1.6;
            color: #333;
        }

        .highlight {
            color: #d81b60;
            font-weight: bold;
        }

        footer {
            text-align: center;
            margin-top: 30px;
            color: #777;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .container {
                width: 85%;
                padding: 25px;
                margin: 25px auto;
            }
        }
    </style>
</head>

<body>

    <h1>TERMS</h1>

    <div class="container">

        <header>
            <div class="logo">URBAN BLOSSOM</div>
        </header>

        <h2>Terms and Policies</h2>

        <p>
            By using this website, users agree to follow the terms and conditions
            mentioned below. Please read them carefully before placing an order.
        </p>

        <ol>

            <li>
                <strong>Use of Website</strong><br>
                Users are expected to provide accurate information while using
                the website and placing orders. The website must not be used
                for unlawful activities.
            </li>

            <li>
                <strong>Website Content and Copyright</strong><br>
                This website is operated by Urban Blossom. All website content,
                including text, images, designs and logos, is intended for
                personal use. Reproduction or commercial use without permission
                is not allowed.
            </li>

            <li>
                <strong>Product Information</strong><br>
                Bouquet images are for illustration purposes. Actual products
                may vary slightly in appearance, colour or arrangement depending
                on seasonal flower availability. Product availability may change
                from time to time.
            </li>

            <li>
                <strong>Order Processing and Delivery</strong><br>
                All orders are subject to product availability. Estimated delivery
                times may vary depending on location, weather conditions and
                other unforeseen circumstances.
            </li>

            <li>
                <strong>Custom Messages and Urgent Delivery</strong><br>
                Custom messages are charged at ₹5 per character. Urgent delivery
                carries an additional charge of ₹200, as displayed during
                product selection.
            </li>

            <li>
                <strong>Cancellation and Refunds</strong><br>
                Since flowers are perishable products, cancellation requests
                should be made as early as possible. Refunds or replacements
                may be considered for damaged or incorrect products after
                the issue is reported with appropriate details.
            </li>

            <li>
                <strong>Returns and Replacements</strong><br>
                Fresh flower products generally cannot be returned. Customers
                should report damaged or incorrect deliveries within 24 hours
                of receiving the product for consideration.
            </li>

            <li>
                <strong>Customer Information</strong><br>
                Users should provide correct contact and delivery details.
                Urban Blossom will use the information submitted through the
                website for order processing and customer communication.
            </li>

            <li>
                <strong>Changes to Terms</strong><br>
                Urban Blossom reserves the right to update these terms and
                conditions whenever necessary. Users are encouraged to review
                this page periodically.
            </li>

        </ol>

        <footer>
            © 2026 Urban Blossom | All Rights Reserved
        </footer>

    </div>

</body>

</html>