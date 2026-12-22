<?php require_once __DIR__ . '/../controllers/ProfileOController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/organization.css">
        <script src="../public/asset/js/profileO.js"></script>
        <title>Organization Profile</title>
    </head>
    <body>
        <div class="sidebar">
            <span class="brand-name">I'm IN</span>
            <a href="dashO.php">Dashboard</a>
            <a href="addJob.php">Add Job</a>
            <a href="applicationsO.php">Applications</a>
            <a href="profileO.php" class="active">My Profile</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="main-section">
            <div class="card header-card">
                <h1><?php echo htmlspecialchars($Name, ENT_QUOTES, 'UTF-8'); ?></h1>
                <p>Username: <?php echo htmlspecialchars($Username, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div class="card form-card">
                <h3>Update Profile</h3>
                <p class="success"><?php echo htmlspecialchars($ProfileMessage, ENT_QUOTES, 'UTF-8'); ?></p>
                <form action="profileO.php" method="POST" onsubmit="return validateOrganizationProfile()">
                    <label for="name">Organization name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($Name, ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="NameError" class="error"><?php echo htmlspecialchars($NameError, ENT_QUOTES, 'UTF-8'); ?></span>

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

                    <input type="submit" id="submit" name="updateProfile" value="Update Profile">
                </form>
            </div>

            <div class="card form-card">
                <h3>Change Password</h3>
                <p class="success"><?php echo htmlspecialchars($PasswordMessage, ENT_QUOTES, 'UTF-8'); ?></p>
                <form action="profileO.php" method="POST" onsubmit="return validateOrganizationPassword()">
                    <label for="currentPassword">Current password</label>
                    <input type="password" id="currentPassword" name="currentPassword">
                    <span id="CurrentPasswordError" class="error"><?php echo htmlspecialchars($CurrentPasswordError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="newPassword">New password</label>
                    <input type="password" id="newPassword" name="newPassword">
                    <span id="NewPasswordError" class="error"><?php echo htmlspecialchars($NewPasswordError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="newPasswordAgain">New password again</label>
                    <input type="password" id="newPasswordAgain" name="newPasswordAgain">
                    <span id="NewPasswordAgainError" class="error"><?php echo htmlspecialchars($NewPasswordAgainError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <input type="submit" id="passwordSubmit" name="changePassword" value="Change Password">
                </form>
            </div>
        </div>
    </body>
</html>
