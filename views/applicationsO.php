<?php require_once __DIR__ . '/../controllers/ApplicationsOController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/organization.css">
        <title>Applications</title>
    </head>
    <body>
        <div class="sidebar">
            <span class="brand-name">I'm IN</span>
            <a href="dashO.php">Dashboard</a>
            <a href="addJob.php">Add Job</a>
            <a href="applicationsO.php" class="active">Applications</a>
            <a href="profileO.php">My Profile</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="main-section">
            <div class="card">
                <h1>Applications</h1>
                <?php if ($ApplicationMessage != "") { ?>
                    <p class="error"><?php echo htmlspecialchars($ApplicationMessage, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php } ?>
                <?php if (!$Applications) { ?>
                    <p>No applications yet</p>
                <?php } else { ?>
                    <table>
                        <tr>
                            <th>Volunteer name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Skills</th>
                            <th>Job title</th>
                            <th>Message</th>
                            <th>CV</th>
                            <th>Status</th>
                            <th>Applied date</th>
                            <th>Actions</th>
                        </tr>
                        <?php foreach ($Applications as $application) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($application->name, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($application->email, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($application->phone, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($application->skills, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($application->title, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($application->message, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if ($application->cv_file != "") { ?>
                                        <a href="../uploads/cv/<?php echo htmlspecialchars(basename($application->cv_file), ENT_QUOTES, 'UTF-8'); ?>" target="_blank"><?php echo htmlspecialchars($application->cv_file, ENT_QUOTES, 'UTF-8'); ?></a>
                                    <?php } ?>
                                </td>
                                <td class="<?php echo htmlspecialchars($application->status, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(ucfirst($application->status), ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($application->applied_at, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if ($application->status == "pending") { ?>
                                        <form action="applicationsO.php" method="POST" class="inline-form">
                                            <input type="hidden" name="applicationId" value="<?php echo htmlspecialchars($application->id, ENT_QUOTES, 'UTF-8'); ?>">
                                            <button type="submit" name="action" value="approve">Approve</button>
                                        </form>
                                        <form action="applicationsO.php" method="POST" class="inline-form">
                                            <input type="hidden" name="applicationId" value="<?php echo htmlspecialchars($application->id, ENT_QUOTES, 'UTF-8'); ?>">
                                            <button type="submit" name="action" value="reject" class="danger-btn">Reject</button>
                                        </form>
                                    <?php } ?>
                                    <?php if ($application->status == "approved") { ?>
                                        <form action="applicationsO.php" method="POST" class="inline-form" onsubmit="return confirm('Are you sure?')">
                                            <input type="hidden" name="applicationId" value="<?php echo htmlspecialchars($application->id, ENT_QUOTES, 'UTF-8'); ?>">
                                            <button type="submit" name="action" value="remove" class="danger-btn">Remove</button>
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
