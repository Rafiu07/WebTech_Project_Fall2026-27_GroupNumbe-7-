<?php require_once __DIR__ . '/../controllers/ApplicationsVController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/volunteer.css">
        <title>My Applications</title>
    </head>
    <body>
        <div class="sidebar">
            <span class="brand-name">I'm IN</span>
            <a href="dashV.php">Dashboard</a>
            <a href="vacanciesV.php">Vacancies</a>
            <a href="applicationsV.php" class="active">My Applications</a>
            <a href="profileV.php">My Profile</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="main-section">
            <div class="card">
                <h1>My Applications</h1>
                <?php if (!$Applications) { ?>
                    <p>You have not applied for any job yet</p>
                <?php } else { ?>
                    <table>
                        <tr>
                            <th>Job title</th>
                            <th>Organization</th>
                            <th>Location</th>
                            <th>Applied date</th>
                            <th>CV file name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        <?php foreach ($Applications as $application) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($application->title, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($application->organization, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($application->location, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($application->applied_at, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if ($application->cv_file != "") { ?>
                                        <a href="../uploads/cv/<?php echo htmlspecialchars(basename($application->cv_file), ENT_QUOTES, 'UTF-8'); ?>" target="_blank"><?php echo htmlspecialchars($application->cv_file, ENT_QUOTES, 'UTF-8'); ?></a>
                                    <?php } ?>
                                </td>
                                <td class="<?php echo htmlspecialchars($application->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(ucfirst($application->status), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if ($application->status == "pending") { ?>
                                        <form action="applicationsV.php" method="POST" onsubmit="return confirm('Are you sure you want to cancel this application?')">
                                            <input type="hidden" name="applicationId" value="<?php echo htmlspecialchars($application->id, ENT_QUOTES, 'UTF-8'); ?>">
                                            <button type="submit" name="action" value="cancel" class="danger-btn">Cancel</button>
                                        </form>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } ?>
            </div>
        </div>
    </body>
</html>
