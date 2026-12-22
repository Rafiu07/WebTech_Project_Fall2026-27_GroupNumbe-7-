<?php require_once __DIR__ . '/../controllers/AddOrganizationController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/admin.css">
        <script src="../public/asset/js/addOrganization.js"></script>
        <title>Add Organization</title>
    </head>
    <body>
        <div class="sidebar">
            <span class="brand-name">I'm IN</span>
            <a href="adminDashboard.php">Organizations</a>
            <a href="addOrganization.php" class="active">Add Organization</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="main-section">
            <div class="card form-card">
                <h1>Add Organization</h1>
                <form action="addOrganization.php" method="POST" onsubmit="return validateOrganization()">
                    <label for="name">Organization name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($Name, ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="NameError" class="error"><?php echo htmlspecialchars($NameError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($Username, ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="UsernameError" class="error"><?php echo htmlspecialchars($UsernameError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="EmailError" class="error"><?php echo htmlspecialchars($EmailError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($Phone, ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="PhoneError" class="error"><?php echo htmlspecialchars($PhoneError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($Address, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <span id="AddressError" class="error"><?php echo htmlspecialchars($AddressError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($Description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <span id="DescriptionError" class="error"><?php echo htmlspecialchars($DescriptionError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                    <span id="PasswordError" class="error"><?php echo htmlspecialchars($PasswordError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="confirmPassword">Confirm password</label>
                    <input type="password" id="confirmPassword" name="confirmPassword">
                    <span id="ConfirmPasswordError" class="error"><?php echo htmlspecialchars($ConfirmPasswordError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <input type="submit" id="submit" value="Add Organization">
                </form>
            </div>
        </div>
    </body>
</html>
