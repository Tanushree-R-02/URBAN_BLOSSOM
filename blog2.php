<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

require_once "db.php";

$errorMessage = "";
$successMessage = "";

// Handle comment submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_comment'])) {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $comment = trim($_POST['comment'] ?? '');

    if (strlen($name) < 3) {
        $errorMessage = "Name must be at least 3 characters.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Please enter a valid email address.";
    } elseif (strlen($comment) < 5) {
        $errorMessage = "Comment must be at least 5 characters.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO blog_comments (name, email, comment) VALUES (?, ?, ?)"
        );

        if ($stmt) {

            $stmt->bind_param("sss", $name, $email, $comment);

            if ($stmt->execute()) {
                $successMessage = "Comment posted successfully! 🌸";
            } else {
                $errorMessage = "Unable to post comment. Please try again.";
            }

            $stmt->close();
        } else {
            $errorMessage = "Unable to process your comment.";
        }
    }
}

// Fetch all comments
$comments = $conn->query(
    "SELECT * FROM blog_comments ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Flower Bouquet Preservation | Urban Blossoms</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #d8c3e2;
        }

        .blog-wrapper {
            width: 70%;
            margin: 60px auto;
            background: #f4f4f4;
            padding: 40px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .blog-wrapper h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .blog-image {
            text-align: center;
            margin-bottom: 30px;
        }

        .blog-image img {
            width: 350px;
            height: 220px;
            border-radius: 20px;
            object-fit: cover;
        }

        .blog-content {
            line-height: 1.8;
            font-size: 16px;
            margin-bottom: 40px;
            text-align: justify;
        }

        .comment-section h2 {
            margin-bottom: 15px;
        }

        textarea,
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background: #c084c6;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #a35aa9;
        }

        .comment-box {
            background: white;
            padding: 15px;
            margin-top: 15px;
            border-left: 4px solid #c084c6;
        }

        .comment-box h4 {
            margin: 0;
        }

        .comment-box small {
            color: gray;
        }

        .success {
            color: green;
            margin-bottom: 10px;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }

        @media(max-width:768px) {
            .blog-wrapper {
                width: 90%;
                padding: 20px;
                box-sizing: border-box;
            }

            .blog-image img {
                width: 100%;
                height: auto;
            }
        }
    </style>

</head>

<body>

    <div class="blog-wrapper">

        <h1>How to Preserve a Flower Bouquet: Keep Your Memories Fresh</h1>

        <div class="blog-image">
            <img src="images/image4.png" alt="Flower Bouquet">
        </div>

        <div class="blog-content">

            Flowers symbolize love, celebration, and unforgettable memories.
            Preserving your bouquet allows you to keep those emotions alive forever.

            <br><br>

            <b>1. Air Drying:</b>
            Hang flowers upside down in a dry, dark space for 2–3 weeks.

            <br><br>

            <b>2. Pressing:</b>
            Place flowers between parchment paper in a heavy book for framed keepsakes.

            <br><br>

            <b>3. Silica Gel Method:</b>
            Keeps flowers vibrant and well-shaped.

            <br><br>

            <b>4. Resin Preservation:</b>
            Turn bouquets into artistic paperweights or jewelry.

        </div>

        <!-- Comment Section -->
        <div class="comment-section">

            <h2>Leave a Reply</h2>

            <?php if ($successMessage != ""): ?>
                <div class="success">
                    <?php echo htmlspecialchars($successMessage); ?>
                </div>
            <?php endif; ?>

            <?php if ($errorMessage != ""): ?>
                <div class="error">
                    <?php echo htmlspecialchars($errorMessage); ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="commentForm">

                <textarea
                    name="comment"
                    id="comment"
                    placeholder="Write your comment here..."
                    required></textarea>

                <input
                    type="text"
                    name="name"
                    id="name"
                    placeholder="Enter your name"
                    required>

                <input
                    type="email"
                    name="email"
                    id="email"
                    placeholder="Enter your email"
                    required>

                <button type="submit" name="submit_comment">
                    POST COMMENT
                </button>

            </form>

            <h2>Comments:</h2>

            <?php
            if ($comments && $comments->num_rows > 0) {

                while ($row = $comments->fetch_assoc()) {

                    echo '<div class="comment-box">';

                    echo '<h4>' . htmlspecialchars($row['name']) . '</h4>';

                    echo '<small>' . htmlspecialchars($row['created_at']) . '</small>';

                    echo '<p>' . htmlspecialchars($row['comment']) . '</p>';

                    echo '</div>';
                }
            } else {

                echo "<p>No comments yet. Be the first to comment!</p>";
            }
            ?>

        </div>

    </div>

    <script>
        document.getElementById("commentForm").addEventListener("submit", function(e) {

            let name = document.getElementById("name").value.trim();
            let email = document.getElementById("email").value.trim();
            let comment = document.getElementById("comment").value.trim();

            if (name.length < 3) {
                alert("Name must be at least 3 characters.");
                e.preventDefault();
                return;
            }

            if (comment.length < 5) {
                alert("Comment must be at least 5 characters.");
                e.preventDefault();
                return;
            }

            if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
                alert("Enter a valid email address.");
                e.preventDefault();
                return;
            }

        });
    </script>

</body>

</html>

<?php
$conn->close();
?>