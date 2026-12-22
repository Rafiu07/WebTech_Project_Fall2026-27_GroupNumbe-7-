<?php require_once __DIR__ . '/../controllers/DashboardController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/dashV.css">
        <script src="../public/asset/js/dashV.js"></script>
        <title>Volunteer Dashboard</title>
    </head>
    <body>
        <div class="sidebar">
            <span class="brand-name">I'm IN</span>
            <a href="dashV.php" class="active">Dashboard</a>
            <a href="profileV.php">My Profile</a>
            <a href="vacanciesV.php">Vacancies</a>
            <a href="applicationsV.php">My Applications</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="main-section">

            <div class="top-bar">
                <button type="button" id="profileBtn" onclick="toggleProfile()">
                    <span class="avatar"><?php echo htmlspecialchars(strtoupper(substr($VolunteerName, 0, 1)), ENT_QUOTES, 'UTF-8'); ?></span> <?php echo htmlspecialchars($Username, ENT_QUOTES, 'UTF-8'); ?>
                </button>
                <div id="profileMenu">
                    <a href="profileV.php">My Profile</a>
                    <a href="logout.php">Log out</a>
                </div>
            </div>

            <div class="welcome">
                <h1>Welcome Back, <?php echo htmlspecialchars($VolunteerName, ENT_QUOTES, 'UTF-8'); ?>!</h1>
                <p>There are <?php echo htmlspecialchars($statVacancies, ENT_QUOTES, 'UTF-8'); ?> community initiatives. Ready to make an impact?</p>
                <a href="vacanciesV.php" id="exploreBtn">Explore Causes</a>

                <h3>What is happening with your volunteer work:</h3>
                <div class="stats">
                    <div class="stat-box">Available Vacancies<strong><?php echo htmlspecialchars($statVacancies, ENT_QUOTES, 'UTF-8'); ?></strong></div>
                    <div class="stat-box">Applications Sent<strong id="statApplied"><?php echo htmlspecialchars($statApplied, ENT_QUOTES, 'UTF-8'); ?></strong></div>
                    <div class="stat-box">Pending Applications<strong><?php echo htmlspecialchars($statPending, ENT_QUOTES, 'UTF-8'); ?></strong></div>
                    <div class="stat-box">Approved Applications<strong><?php echo htmlspecialchars($statApproved, ENT_QUOTES, 'UTF-8'); ?></strong></div>
                </div>
            </div>

            <div class="two-column">
                <div class="card">
                    <h3>Approved Applications</h3>
                    <?php
                    $approvedShown = false;
                    if ($Applications) {
                        foreach ($Applications as $application) {
                            if ($application->status == "approved") {
                                $approvedShown = true;
                    ?>
                                <p><strong><?php echo htmlspecialchars($application->title, ENT_QUOTES, 'UTF-8'); ?></strong><br><?php echo htmlspecialchars($application->organization, ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars($application->location, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php
                            }
                        }
                    }
                    if (!$approvedShown) {
                    ?>
                        <p>No approved applications yet</p>
                    <?php } ?>
                </div>

                <div class="card">
                    <h3>My Applications</h3>
                    <?php if (!$Applications) { ?>
                        <p>You have not applied for any job yet</p>
                    <?php } else { ?>
                        <table>
                            <tr>
                                <th>Opportunity</th>
                                <th>Status</th>
                            </tr>
                            <?php foreach ($Applications as $application) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($application->title, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="<?php echo htmlspecialchars($application->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(ucfirst($application->status), ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php } ?>
                </div>
            </div>

            <div class="card recommended">
                <h3>Recommended For You</h3>
                <?php if (!$Vacancies) { ?>
                    <p>No vacancies available</p>
                <?php } else { ?>
                    <?php foreach ($Vacancies as $vacancy) { ?>
                        <div class="job">
                            <div>
                                <h4><?php echo htmlspecialchars($vacancy->title, ENT_QUOTES, 'UTF-8'); ?></h4>
                                <p><?php echo htmlspecialchars($vacancy->organization, ENT_QUOTES, 'UTF-8'); ?> | <?php echo htmlspecialchars($vacancy->location, ENT_QUOTES, 'UTF-8'); ?> | <?php echo htmlspecialchars($vacancy->required_hours, ENT_QUOTES, 'UTF-8'); ?></p>
                                <span>#VOL-<?php echo htmlspecialchars($vacancy->id, ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <a class="apply-btn" href="vacanciesV.php?job=<?php echo htmlspecialchars($vacancy->id, ENT_QUOTES, 'UTF-8'); ?>">Apply Now</a>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </body>
</html>
