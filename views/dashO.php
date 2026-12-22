<?php require_once __DIR__ . '/../controllers/OrganizationDashboardController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/organization.css">
        <title>Organization Dashboard</title>
    </head>
    <body>
        <div class="sidebar">
            <span class="brand-name">I'm IN</span>
            <a href="dashO.php" class="active">Dashboard</a>
            <a href="addJob.php">Add Job</a>
            <a href="applicationsO.php">Applications</a>
            <a href="profileO.php">My Profile</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="main-section">
            <div class="top-bar">
                <span class="avatar"><?php echo htmlspecialchars(strtoupper(substr($Name, 0, 1)), ENT_QUOTES, 'UTF-8'); ?></span> <?php echo htmlspecialchars($Username, ENT_QUOTES, 'UTF-8'); ?>
            </div>

            <div class="card">
                <h1>Welcome, <?php echo htmlspecialchars($Name, ENT_QUOTES, 'UTF-8'); ?></h1>
                <h3>My Jobs</h3>
                <?php if (!$Jobs) { ?>
                    <p>No jobs added yet</p>
                <?php } else { ?>
                    <table>
                        <tr>
                            <th>Id</th>
                            <th>Title</th>
                            <th>Location</th>
                            <th>Required hours</th>
                            <th>Number of vacancies</th>
                            <th>Date added</th>
                        </tr>
                        <?php foreach ($Jobs as $job) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($job->id, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($job->title, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($job->location, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($job->required_hours, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($job->vacancies, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($job->created_at, ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } ?>
            </div>
        </div>
    </body>
</html>
