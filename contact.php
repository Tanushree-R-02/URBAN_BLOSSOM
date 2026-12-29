<?php
require_once "db.php";

$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullName = trim($_POST['fullName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $queryType = trim($_POST['queryType'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (
        empty($fullName) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[0-9]{10}$/', $mobile) ||
        empty($queryType) ||
        empty($message)
    ) {
        $successMessage = "Please enter valid details ❌";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO contact_messages
            (fullName, email, mobile, queryType, message)
            VALUES (?, ?, ?, ?, ?)"
        );

        if ($stmt) {

            $stmt->bind_param(
                "sssss",
                $fullName,
                $email,
                $mobile,
                $queryType,
                $message
            );

            if ($stmt->execute()) {
                $successMessage = "Message Sent Successfully 🌸";
            } else {
                $successMessage = "Error sending message ❌";
            }

            $stmt->close();
        } else {
            $successMessage = "Error sending message ❌";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us - Urban Blossom</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
        }

        .contact-wrapper {
            width: 85%;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #d63384;
        }

        .icons span {
            margin-left: 15px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        .icons span:hover {
            transform: scale(1.2);
        }

        .contact-container {
            display: flex;
            margin-top: 40px;
            gap: 40px;
        }

        .contact-info {
            width: 45%;
            color: #444;
        }

        .contact-info h2 {
            color: #d63384;
        }

        .contact-info p {
            line-height: 1.6;
        }

        .contact-form {
            width: 55%;
            background: linear-gradient(135deg, #ffe0ec, #e0f7fa);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .contact-form h3 {
            margin-bottom: 20px;
            color: #6a0572;
        }

        .contact-form select,
        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            box-sizing: border-box;
        }

        .contact-form textarea {
            height: 100px;
            resize: none;
        }

        .contact-form button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(45deg, #ff6a88, #ff99ac);
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        .contact-form button:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .success {
            color: green;
            font-weight: bold;
            margin-bottom: 10px;
        }

        @media(max-width:900px) {
            .contact-container {
                flex-direction: column;
            }

            .contact-info,
            .contact-form {
                width: 100%;
                box-sizing: border-box;
            }
        }

        .icons a {
            margin-left: 15px;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="contact-wrapper">

        <div class="navbar">

            <div class="logo">URBAN BLOSSOM</div>

            <div class="icons">
                <a href="index.php">🏠</a>
                <a href="wishlist.php">❤</a>
                <a href="cart.php">🛒</a>
                <a href="account.php">👤</a>
                <a href="reminder.php">📅</a>
            </div>

        </div>

        <div class="contact-container">

            <div class="contact-info">

                <h2>Contact Us</h2>

                <p>Have a query? Reach out to us anytime.</p>

                <p><strong>Email:</strong> support@urbanblossom.in</p>

                <p><strong>Phone:</strong> +91 9876543210</p>

                <p><strong>Address:</strong> Chennai, India</p>

            </div>

            <div class="contact-form">

                <h3>Send us a message</h3>

                <?php if ($successMessage != ""): ?>
                    <div class="success">
                        <?php echo htmlspecialchars($successMessage); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">

                    <select name="queryType" required>
                        <option value="">Type of Query *</option>
                        <option value="Order Issue">Order Issue</option>
                        <option value="Delivery Query">Delivery Query</option>
                        <option value="Refund">Refund</option>
                        <option value="General Question">General Question</option>
                    </select>

                    <input
                        type="text"
                        name="fullName"
                        placeholder="Full Name *"
                        required>

                    <input
                        type="email"
                        name="email"
                        placeholder="Email *"
                        required>

                    <input
                        type="tel"
                        name="mobile"
                        placeholder="Mobile Number *"
                        pattern="[0-9]{10}"
                        maxlength="10"
                        required>

                    <textarea
                        name="message"
                        placeholder="Enter Message *"
                        required></textarea>

                    <button type="submit">SEND REQUEST</button>

                </form>

            </div>

        </div>

    </div>

</body>

</html>