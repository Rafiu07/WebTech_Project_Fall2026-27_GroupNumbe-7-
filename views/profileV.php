<?php require_once __DIR__ . '/../controllers/ProfileController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/profileV.css">
        <script src="../public/asset/js/profileV.js"></script>
        <title>Volunteer Profile</title>
    </head>
    <body>
        <div class="sidebar">
            <span class="brand-name">I'm IN</span>
            <a href="dashV.php">Dashboard</a>
            <a href="vacanciesV.php">Vacancies</a>
            <a href="applicationsV.php">My Applications</a>
            <a href="profileV.php" class="active">My Profile</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="main-section">
            <div class="card header-card">
                <h1><?php echo htmlspecialchars($Name, ENT_QUOTES, 'UTF-8'); ?></h1>
                <p>Username: <?php echo htmlspecialchars($Username, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div class="two-column">
                <div class="left-column">
                    <div class="card form-card">
                        <h3>Update Profile</h3>
                        <p class="success"><?php echo htmlspecialchars($ProfileMessage, ENT_QUOTES, 'UTF-8'); ?></p>
                        <form action="profileV.php" method="POST" onsubmit="return validateVolunteerProfile()">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($Name, ENT_QUOTES, 'UTF-8'); ?>">
                            <span id="NameError" class="error-message"><?php echo htmlspecialchars($NameError, ENT_QUOTES, 'UTF-8'); ?></span>

                            <label for="email">Email</label>
                            <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, 'UTF-8'); ?>">
                            <span id="EmailError" class="error-message"><?php echo htmlspecialchars($EmailError, ENT_QUOTES, 'UTF-8'); ?></span>

                            <label for="phone">Phone</label>
                            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($Phone, ENT_QUOTES, 'UTF-8'); ?>">
                            <span id="PhoneError" class="error-message"><?php echo htmlspecialchars($PhoneError, ENT_QUOTES, 'UTF-8'); ?></span>

                            <label for="address">Address</label>
                            <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($Address, ENT_QUOTES, 'UTF-8'); ?></textarea>
                            <span id="AddressError" class="error-message"><?php echo htmlspecialchars($AddressError, ENT_QUOTES, 'UTF-8'); ?></span>

                            <label for="skills">Skills</label>
                            <select id="skills" name="skills">
                                <option value="">Select Skills</option>
                                <option value="technical" <?php echo $Skills == 'technical' ? 'selected' : ''; ?>>Technical & Digital</option>
                                <option value="media" <?php echo $Skills == 'media' ? 'selected' : ''; ?>>Creative & Media</option>
                                <option value="management" <?php echo $Skills == 'management' ? 'selected' : ''; ?>>Operational & Management</option>
                                <option value="logistics" <?php echo $Skills == 'logistics' ? 'selected' : ''; ?>>Logistics & Support</option>
                            </select>
                            <span id="SkillsError" class="error-message"><?php echo htmlspecialchars($SkillsError, ENT_QUOTES, 'UTF-8'); ?></span>

                            <input type="submit" id="submit" name="updateProfile" value="Update Profile">
                        </form>
                    </div>

                    <div class="card form-card">
                        <h3>Change Password</h3>
                        <p class="success"><?php echo htmlspecialchars($PasswordMessage, ENT_QUOTES, 'UTF-8'); ?></p>
                        <form action="profileV.php" method="POST" onsubmit="return validateVolunteerPassword()">
                            <label for="currentPassword">Current password</label>
                            <input type="password" id="currentPassword" name="currentPassword">
                            <span id="CurrentPasswordError" class="error-message"><?php echo htmlspecialchars($CurrentPasswordError, ENT_QUOTES, 'UTF-8'); ?></span>

                            <label for="newPassword">New password</label>
                            <input type="password" id="newPassword" name="newPassword">
                            <span id="NewPasswordError" class="error-message"><?php echo htmlspecialchars($NewPasswordError, ENT_QUOTES, 'UTF-8'); ?></span>

                            <label for="newPasswordAgain">New password again</label>
                            <input type="password" id="newPasswordAgain" name="newPasswordAgain">
                            <span id="NewPasswordAgainError" class="error-message"><?php echo htmlspecialchars($NewPasswordAgainError, ENT_QUOTES, 'UTF-8'); ?></span>

                            <input type="submit" id="passwordSubmit" name="changePassword" value="Change Password">
                        </form>
                    </div>
                </div>

                <div class="right-column">
                    <div class="card cv-card">
                        <h3>My CV</h3>
                        <p>Attach your latest CV (PDF file).</p>
                        <p class="success"><?php echo htmlspecialchars($CvMessage, ENT_QUOTES, 'UTF-8'); ?></p>
                        <div id="cvInfo" class="cv-info">
                            <?php if ($CvFile == "" || $CvFile == null) { ?>
                                No CV attached yet
                            <?php } else { ?>
                                <a href="../uploads/cv/<?php echo htmlspecialchars(basename($CvFile), ENT_QUOTES, 'UTF-8'); ?>" target="_blank"><?php echo htmlspecialchars($CvFile, ENT_QUOTES, 'UTF-8'); ?></a>
                            <?php } ?>
                        </div>
                        <form action="profileV.php" method="POST" enctype="multipart/form-data" onsubmit="return validateCV()">
                            <input type="file" id="cvFile" name="cvFile">
                            <span id="CvError" class="error-message"><?php echo htmlspecialchars($CvError, ENT_QUOTES, 'UTF-8'); ?></span>
                            <input type="submit" id="cvSubmit" name="uploadCV" value="Upload CV">
                        </form>
                    </div>

                    <div class="card">
                        <h3>Delete Account</h3>
                        <form action="profileV.php" method="POST" onsubmit="return confirm('Are you sure you want to delete your account?')">
                            <button type="submit" name="deleteAccount" class="danger-btn">Delete Account</button>
                        </form>
                    </div>
                </div>
            </div>

            <p class="footer-text">&copy;2026 Volunteer Management System. All rights reserved.</p>
        </div>
    </body>
</html>
