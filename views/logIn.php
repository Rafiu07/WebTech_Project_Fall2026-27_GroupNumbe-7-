<?php require_once __DIR__ . '/../controllers/LoginController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/LogInStyle.css">
        <script src="../public/asset/js/logInScript.js"></script>
        <title>Login Page</title>
    </head>
    <body>
        <div class="login-container">
                <img src="../public/asset/LogIn.jpg" id="sideImage" alt="Login">

                <div class="form-section">
                <div class="brand">
                    <span class="icon"></span>
                    <span class="brand-name">I'm IN</span>
                </div>

                <h1>Welcome Back!</h1>
                <p>Enter Your Details Below</p>

                <form action="logIn.php" method="POST" onsubmit="return collect_login_data()">
                    <label for="Username">Username</label><br>
                    <input type="text" id="Username" name="Username" placeholder="Atia123" value="<?php echo htmlspecialchars($Username ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="UsernameError" class="error-message"><?php echo htmlspecialchars($UsernameError ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                    <br><br>

                    <label for="password">Password</label><br>
                        <input type="password" id="password" name="password" placeholder="Enter your password">
                        <span id="PasswordError" class="error-message"><?php echo htmlspecialchars($PasswordError ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                    <br>

                    <div class="form-options">
                        <label class="remember-label">
                            <input type="checkbox" id="rememberMe" name="rememberMe" <?php if ($Remember) echo "checked"; ?>> Remember me
                        </label>
                    </div>
                    <br><br>

                    <input type="submit" id="submit" value="Log in">
                    <br><br>
                    <span id="Message" class="error-message"><?php echo htmlspecialchars($Message ?? '', ENT_QUOTES, 'UTF-8'); ?></span>

                </form>

                <p class="signup-text">Don't have an account? <a href="reg.php">Sign Up</a></p>
            </div>
        </div>
    </body>
</html>
