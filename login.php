<?php
session_start();

require_once "db.php";

if (isset($_POST['login'])) {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {

        echo "<script>alert('Please enter valid login details');</script>";
    } else {

        // Find user using prepared statement
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");

        if ($stmt) {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {

                $row = $result->fetch_assoc();

                // Verify hashed password
                $passwordValid = password_verify(
                    $password,
                    $row['password']
                );

                // Support older accounts with plain-text passwords
                if (
                    !$passwordValid &&
                    hash_equals($row['password'], $password)
                ) {

                    $passwordValid = true;

                    // Upgrade old password to secure hash
                    $newHash = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $update = $conn->prepare(
                        "UPDATE users SET password = ? WHERE id = ?"
                    );

                    if ($update) {
                        $update->bind_param(
                            "si",
                            $newHash,
                            $row['id']
                        );

                        $update->execute();
                        $update->close();
                    }
                }

                if ($passwordValid) {

                    session_regenerate_id(true);

                    $_SESSION['user'] = $row['name'];

                    header("Location: index.php");
                    exit();
                } else {

                    echo "<script>alert('Incorrect Password');</script>";
                }
            } else {

                echo "<script>alert('User Not Found');</script>";
            }

            $stmt->close();
        } else {

            echo "<script>alert('Unable to process login. Please try again.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Urban Blossoms</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <div class="form-container">

        <h2>Login</h2>

        <form method="POST" onsubmit="return validateLogin()">

            <input
                type="email"
                name="email"
                placeholder="Email"
                required>

            <input
                type="password"
                name="password"
                id="loginPass"
                placeholder="Password"
                required>

            <button type="submit" name="login">
                Login
            </button>

            <p>
                Don't have an account?
                <a href="register.php">Register</a>
            </p>

        </form>

    </div>

    <script src="js/script.js"></script>

</body>

</html>

<?php
$conn->close();
?>