<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Terms and Policies</title>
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
            By using this site the user has <span class="highlight">unconditionally accepted</span>
            the terms and conditions of use as given hereunder and/or elsewhere in the site.
        </p>

        <ol>
            <li>
                The user may carefully read all the information on products and services
                as provided in relevant sections and in FAQs.
            </li>

            <li>
                This site is operated by Tanu Pvt Ltd (Urban Blossom), master licensee of the brand
                Urban Blossom owned by Urban Blossom British Unit.
                No material from this site may be copied, reproduced, republished, transmitted,
                downloaded, uploaded or used for commercial purposes without written permission.
            </li>
            <li>
                Product Information

                Describe that bouquet images are for illustration; actual products may vary slightly.

                Provide information about availability, sizes, and seasonal variations.
            </li>
            <li>
                Order Processing & Delivery

                Orders are subject to availability.

                Estimated delivery times will be provided but may vary.

                Mention that delays can occur due to unforeseen circumstances (weather, stock shortages).

                Explain cancellation/refund policy.
            </li>
            <li>
                Refunds & Returns

                Fresh flower products generally cannot be returned.

                Refunds or replacements may be offered only for damaged or incorrect products.

                Users must report issues within a specified timeframe (e.g., 24–48 hours).
            </li>
















        </ol>

        <footer>
            © 2026 Urban Blossom | All Rights Reserved
        </footer>
    </div>

</body>

</html>