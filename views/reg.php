<?php require_once __DIR__ . '/../controllers/RegistrationController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/reg.css">
        <script src="../public/asset/js/reg.js"></script>
        <title>Volunteer Registration</title>
    </head>
    <body>
        <div class="reg-container">
            <img src="../public/asset/reg.jpg" id="BackImage" alt="Registration">

            <div class="form-section">
                <div class="brand">
                    <span class="icon"></span>
                    <span class="brand-name">I'm IN</span>
                </div>

                <h1>Volunteer Registration</h1>
                <p>Fill out the form below to register as a volunteer.</p>

                <div class="notice">
                    <h3>Application Guidelines</h3>
                    <p>Please fill out all required fields accurately.</p>
                </div>

                <form action="reg.php" method="POST" onsubmit="return collect_reg_data()">

                    <h3>Volunteer Info</h3>

                    <label for="volunteerName">Name</label><br>
                    <input type="text" id="volunteerName" name="volunteerName" placeholder="Enter your full name" value="<?php echo htmlspecialchars($volunteerName ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="NameError" class="error"><?php echo htmlspecialchars($NameError ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                    <br><br>

                    <label for="username">Username</label><br>
                    <input type="text" id="username" name="username" placeholder="Enter your username" value="<?php echo htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="UsernameError" class="error"><?php echo htmlspecialchars($UsernameError ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                    <br><br>

                    <label for="volunteerEmail">Email</label><br>
                    <input type="text" id="volunteerEmail" name="volunteerEmail" placeholder="xyz@gmail.com" value="<?php echo htmlspecialchars($volunteerEmail ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="EmailError" class="error"><?php echo htmlspecialchars($EmailError ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                    <br><br>

                    <label for="volunteerPhone">Phone number</label><br>
                    <input type="text" id="volunteerPhone" name="volunteerPhone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($volunteerPhone ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="PhoneError" class="error"><?php echo htmlspecialchars($PhoneError ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                    <br><br>

                    <label for="volunteerAddress">Address</label><br>
                    <textarea id="volunteerAddress" name="volunteerAddress" placeholder="Enter your home address" rows="4"><?php echo htmlspecialchars($volunteerAddress ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <span id="AddressError" class="error"><?php echo htmlspecialchars($AddressError ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                    <br><br>

                    <label for="skills">Skills</label><br>
                    <select id="skills" name="skills">
                        <option value="">Select Skills</option>
                        <option value="technical" <?php echo isset($skills) && $skills == 'technical' ? 'selected' : ''; ?>>Technical & Digital</option>
                        <option value="media" <?php echo isset($skills) && $skills == 'media' ? 'selected' : ''; ?>>Creative & Media</option>
                        <option value="management" <?php echo isset($skills) && $skills == 'management' ? 'selected' : ''; ?>>Operational & Management</option>
                        <option value="logistics" <?php echo isset($skills) && $skills == 'logistics' ? 'selected' : ''; ?>>Logistics & Support</option>
                    </select>
                    <span id="SkillsError" class="error"><?php echo htmlspecialchars($SkillsError ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                    <br><br>

                    <label for="password">Password</label><br>
                    <input type="password" id="password" name="password" placeholder="Enter your password">
                    <span id="PasswordError" class="error"><?php echo htmlspecialchars($PasswordError ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                    <br><br>

                    <label for="confirmPassword">Confirm password</label><br>
                    <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password">
                    <span id="ConfirmPasswordError" class="error"><?php echo htmlspecialchars($ConfirmPasswordError ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                    <br><br>

                    <input type="submit" id="submit" value="Register">
                    <br><br>
                    <input type="reset" id="reset" value="Reset">
                    <br><br>
                </form>

                <p class="signup-text">Already have an account? <a href="logIn.php">Log in</a></p>
                <p class="signup-text">&copy;2026 Volunteer Management System. All rights reserved.</p>
            </div>
        </div>
    </body>
</html>
