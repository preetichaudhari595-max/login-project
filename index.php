<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <input type="checkbox" id="check">

    <div class="forms">

        <!-- Login Form -->
        <div class="form login">
            <header>Login</header>

            <form action="login.php" method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="submit" name="login" value="Login">
</form>


            <label for="check">Don't have an account? Register</label>
        </div>

        <!-- Register Form -->
        <div class="form signup">
            <header>Register</header>

           <form action="register.php" method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="submit" name="register" value="Register">
</form>


            <label for="check">Already have an account? Login</label>
        </div>

    </div>

</div>

</body>
</html>
