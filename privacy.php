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

    <title>Privacy Policy - Urban Blossom</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #a18cd1, #fbc2eb);
        }

        .container {
            width: 80%;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            font-size: 40px;
            color: #6a11cb;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #ff6a88;
            border-bottom: 3px solid #ff99ac;
            padding-bottom: 5px;
        }

        p {
            line-height: 1.6;
            color: #444;
        }

        ul {
            margin-left: 20px;
        }

        li {
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .highlight {
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            padding: 10px;
            border-radius: 10px;
        }

        .home {
            display: block;
            text-align: right;
            text-decoration: none;
            font-size: 22px;
        }

        footer {
            text-align: center;
            margin-top: 30px;
            color: #777;
            font-size: 14px;
        }

        @media(max-width: 768px) {
            .container {
                width: 85%;
                padding: 20px;
            }

            h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <a href="index.php" class="home" title="Home">🏠</a>

        <h1>Privacy Policy</h1>

        <p class="highlight">
            This Privacy Policy explains how Urban Blossom collects, uses,
            stores and protects the personal information provided by customers
            while using our website.
        </p>

        <h2>1. Information We Collect</h2>

        <p>
            We may collect personal information such as:
        </p>

        <ul>
            <li>Name and email address during registration.</li>
            <li>Contact number and details submitted through the contact form.</li>
            <li>Information provided while submitting customer reviews.</li>
            <li>Other details voluntarily provided while using our website.</li>
        </ul>

        <h2>2. How We Use Your Information</h2>

        <p>We use the collected information for the following purposes:</p>

        <ul>
            <li>To create and manage customer accounts.</li>
            <li>To respond to customer questions and complaints.</li>
            <li>To manage website features and customer interactions.</li>
            <li>To improve our products and services.</li>
            <li>To maintain website security and functionality.</li>
        </ul>

        <h2>3. Data Storage and Protection</h2>

        <p>
            Customer account details, contact messages and blog comments
            are stored in our database. Customer reviews are stored in a
            website text file. We take reasonable steps to protect this
            information from unauthorized access, modification or disclosure.
        </p>

        <h2>4. Sharing of Information</h2>

        <p>
            We do not intend to sell customers' personal information.
            Information may be shared when required to provide our services,
            comply with legal obligations or protect the security of our website.
        </p>

        <h2>5. Cookies and Browser Storage</h2>

        <p>
            Our website uses PHP sessions to maintain login information and
            browser localStorage to save reminder details. Reminder information
            is stored in the user's browser and may not be available on another
            device or browser.
        </p>

        <h2>6. Third-Party Websites</h2>

        <p>
            Our website may contain links to external websites such as
            Facebook, Instagram and LinkedIn. We are not responsible for
            the privacy practices or content of those external websites.
        </p>

        <h2>7. User Responsibility</h2>

        <p>
            Users should keep their login credentials confidential and avoid
            sharing their account passwords with others.
        </p>

        <h2>8. Changes to This Privacy Policy</h2>

        <p>
            Urban Blossom may update this Privacy Policy from time to time.
            Any changes will be reflected on this page.
        </p>

        <footer>
            © 2026 Urban Blossom | All Rights Reserved
        </footer>

    </div>

</body>

</html>