<?php
include "config.php";

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Simple strong password condition
    if (
        strlen($password) < 8 ||
        !preg_match("/[A-Z]/", $password) ||
        !preg_match("/[a-z]/", $password) ||
        !preg_match("/[0-9]/", $password) ||
        !preg_match("/[@$!%*?&]/", $password)
    ) {
        echo "<script>alert('Password must have 8 characters, 1 uppercase, 1 lowercase, 1 number and 1 special character');</script>";
    } else {

        // Check duplicate email
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {
            echo "<script>alert('Email already exists!');</script>";
        } else {

            $sql = "INSERT INTO users (name, email, password)
                    VALUES ('$name', '$email', '$password')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Register | Urban Blossoms</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="form-container">
        <h2>Register</h2>
        <form method="POST" onsubmit="return validateRegister()">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" id="regPass" placeholder="Password" required>
            <button type="submit" name="register">Register</button>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
    <script src="js/script.js"></script>
</body>

</html>