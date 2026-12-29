<?php
$success = "";

// Available products
$products = [
    "Rose Bouquet",
    "Pink Lily Bouquet",
    "Orange Lily Bouquet",
    "Bell Flower Bouquet",
    "White Lily Bouquet",
    "Pink Orchid Bouquet",
    "Lily & Orchid Bouquet",
    "Sunflower & Roses Bouquet"
];

// When form is submitted
if (isset($_POST['submit'])) {

    $name = trim($_POST['name']);
    $product = trim($_POST['product']);
    $rating = (int) $_POST['rating'];
    $review = trim($_POST['review']);

    // Validate input
    if (
        $name !== "" &&
        in_array($product, $products) &&
        $rating >= 1 && $rating <= 5 &&
        $review !== ""
    ) {
        // Store review safely as JSON
        $reviewData = [
            "name" => $name,
            "product" => $product,
            "rating" => $rating,
            "review" => $review,
            "date" => date("d-m-Y")
        ];

        file_put_contents(
            "reviews.txt",
            json_encode($reviewData, JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );

        $success = "Thank you for your review!";
    } else {
        $success = "Please fill in all fields correctly.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reviews - Urban Blossoms</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe6f2;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 50%;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #ff1493;
        }

        h3 {
            color: #d63384;
        }

        input,
        textarea,
        select {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            margin: 9px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            padding: 11px 18px;
            background: #ff1493;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #d63384;
        }

        .review-box {
            background: #fff0f5;
            padding: 15px;
            margin-top: 12px;
            border-radius: 8px;
            border-left: 4px solid #ff1493;
        }

        .success {
            color: green;
            text-align: center;
            margin: 12px;
        }

        .home {
            float: right;
            text-decoration: none;
            font-size: 22px;
        }

        .date {
            color: #777;
            font-size: 12px;
        }

        @media(max-width: 768px) {
            .container {
                width: 90%;
                margin: 20px auto;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>
            Customer Reviews
            <a href="index.php" class="home" title="Home">🏠</a>
        </h2>

        <?php if ($success != "") { ?>
            <div class="success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php } ?>

        <h3>Share Your Experience 💗</h3>

        <!-- Review Form -->
        <form method="POST">

            <input
                type="text"
                name="name"
                placeholder="Your Name"
                maxlength="100"
                required>

            <select name="product" required>
                <option value="">Select Product</option>

                <?php foreach ($products as $p) { ?>
                    <option value="<?php echo htmlspecialchars($p); ?>">
                        <?php echo htmlspecialchars($p); ?>
                    </option>
                <?php } ?>

            </select>

            <select name="rating" required>
                <option value="">Select Rating</option>
                <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                <option value="4">⭐⭐⭐⭐ (4)</option>
                <option value="3">⭐⭐⭐ (3)</option>
                <option value="2">⭐⭐ (2)</option>
                <option value="1">⭐ (1)</option>
            </select>

            <textarea
                name="review"
                placeholder="Write your review..."
                maxlength="1000"
                required></textarea>

            <button type="submit" name="submit">
                Submit Review
            </button>

        </form>

        <hr>

        <h3>All Customer Reviews 🌸</h3>

        <?php
        if (file_exists("reviews.txt") && filesize("reviews.txt") > 0) {

            $reviews = file("reviews.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($reviews as $r) {

                $data = json_decode($r, true);

                // Display JSON-format reviews
                if (is_array($data)) {

                    $n = htmlspecialchars($data['name'] ?? '');
                    $p = htmlspecialchars($data['product'] ?? '');
                    $rat = (int) ($data['rating'] ?? 0);
                    $rev = htmlspecialchars($data['review'] ?? '');
                    $date = htmlspecialchars($data['date'] ?? '');

                    echo "<div class='review-box'>";
                    echo "<strong>🌷 " . $p . "</strong><br><br>";
                    echo "<strong>" . $n . "</strong><br>";
                    echo str_repeat("⭐", max(0, min(5, $rat)));
                    echo "<p>" . nl2br($rev) . "</p>";
                    echo "<span class='date'>" . $date . "</span>";
                    echo "</div>";
                } else {
                    // Display old reviews saved in the original name|rating|review format
                    $old = explode("|", $r, 3);

                    if (count($old) === 3) {
                        echo "<div class='review-box'>";
                        echo "<strong>" . htmlspecialchars($old[0]) . "</strong><br>";
                        echo str_repeat("⭐", max(0, min(5, (int)$old[1])));
                        echo "<p>" . nl2br(htmlspecialchars($old[2])) . "</p>";
                        echo "<span class='date'>Previous review</span>";
                        echo "</div>";
                    }
                }
            }
        } else {
            echo "<p>No reviews yet. Be the first to share your experience! 💕</p>";
        }
        ?>

    </div>

</body>

</html>