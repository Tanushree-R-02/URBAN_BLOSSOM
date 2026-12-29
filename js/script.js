<form method="POST" onsubmit="return validateRegister()">

<input type="text"
       name="name"
       placeholder="Full Name"
       required
       minlength="3">

<input type="email"
       name="email"
       placeholder="Email Address"
       required>

<input type="password"
       name="password"
       id="regPass"
       placeholder="Password"
       required
       minlength="8"
       pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[@$!%*?&]).{8,}"
       title="Password must contain 8 characters, uppercase, lowercase, number and special character">

<button type="submit" name="register">Register</button>

<p>Already have an account? <a href="login.php">Login</a></p>

</form>