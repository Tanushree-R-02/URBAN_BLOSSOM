<?php
$conn = new mysqli("localhost", "root", "", "urban_blossoms", "3307");

if ($conn->connect_error) {
    die("Database Connection Failed");
}

$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullName = $conn->real_escape_string($_POST['fullName']);
    $email = $conn->real_escape_string($_POST['email']);
    $mobile = $conn->real_escape_string($_POST['mobile']);
    $queryType = $conn->real_escape_string($_POST['queryType']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_messages 
            (fullName, email, mobile, queryType, message)
            VALUES 
            ('$fullName', '$email', '$mobile', '$queryType', '$message')";

    if ($conn->query($sql) === TRUE) {
        $successMessage = "Message Sent Successfully 🌸";
    } else {
        $successMessage = "Error sending message ❌";
    }
}

$conn->close();
?>
<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
    }

    /* MAIN WRAPPER */
    .contact-wrapper {
        width: 85%;
        margin: 50px auto;
        background: rgba(255, 255, 255, 0.95);
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    /* NAVBAR */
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

    /* CONTENT LAYOUT */
    .contact-container {
        display: flex;
        margin-top: 40px;
        gap: 40px;
    }

    /* LEFT SIDE */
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

    /* RIGHT SIDE FORM */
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
    }

    .contact-form textarea {
        height: 100px;
        resize: none;
    }

    /* COLORFUL BUTTON */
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

    /* RESPONSIVE */
    @media(max-width:900px) {
        .contact-container {
            flex-direction: column;
        }

        .contact-info,
        .contact-form {
            width: 100%;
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
                <a href="logout.php">👤</a>
                <a href="reminder.php"> 📅</a>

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
                    <div class="success"><?php echo $successMessage; ?></div>
                <?php endif; ?>

                <form method="POST" action="">

                    <select name="queryType" required>
                        <option value="">Type of Query *</option>
                        <option>Order Issue</option>
                        <option>Delivery Query</option>
                        <option>Refund</option>
                        <option>General Question</option>
                    </select>

                    <input type="text" name="fullName" placeholder="Full Name *" required>

                    <input type="email" name="email" placeholder="Email *" required>

                    <input type="tel" name="mobile"
                        placeholder="Mobile Number *"
                        pattern="[0-9]{10}" required>

                    <textarea name="message"
                        placeholder="Enter Message *" required></textarea>

                    <button type="submit">SEND REQUEST</button>

                </form>
            </div>

        </div>
    </div>

</body>

</html>