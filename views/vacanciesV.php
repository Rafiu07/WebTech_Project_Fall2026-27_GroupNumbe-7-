<?php require_once __DIR__ . '/../controllers/VacanciesVController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/volunteer.css">
        <script src="../public/asset/js/vacanciesV.js"></script>
        <title>Vacancies</title>
    </head>
    <body>
        <div class="sidebar">
            <span class="brand-name">I'm IN</span>
            <a href="dashV.php">Dashboard</a>
            <a href="vacanciesV.php" class="active">Vacancies</a>
            <a href="applicationsV.php">My Applications</a>
            <a href="profileV.php">My Profile</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="main-section">
            <div class="card">
                <h1>Vacancies</h1>
                <?php if (!$Vacancies) { ?>
                    <p>No vacancies available</p>
                <?php } else { ?>
                    <table class="opportunity-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Opportunity Title</th>
                                <th>Organization</th>
                                <th>Required Hour</th>
                                <th>Location</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($Vacancies as $vacancy) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($vacancy->id, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($vacancy->title, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($vacancy->organization, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($vacancy->required_hours, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($vacancy->location, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><a href="vacanciesV.php?job=<?php echo htmlspecialchars($vacancy->id, ENT_QUOTES, 'UTF-8'); ?>">Apply</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } ?>
            </div>

            <?php if ($ShowApplication) { ?>
                <div class="card form-card">
                    <h3>Application Form</h3>
                    <?php if (!$Job) { ?>
                        <p class="error">Job not found</p>
                    <?php } else { ?>
                        <p><strong>Job title:</strong> <?php echo htmlspecialchars($Job->title, ENT_QUOTES, 'UTF-8'); ?></p>
                        <p><strong>Organization:</strong> <?php echo htmlspecialchars($Job->organization, ENT_QUOTES, 'UTF-8'); ?></p>

                        <?php if ($CvFile == "" || $CvFile == null) { ?>
                            <p class="error">Please upload your CV on your profile first</p>
                            <p><a href="profileV.php">Go to profile</a></p>
                        <?php } else { ?>
                            <p><strong>CV:</strong> <a href="../uploads/cv/<?php echo htmlspecialchars(basename($CvFile), ENT_QUOTES, 'UTF-8'); ?>" target="_blank"><?php echo htmlspecialchars($CvFile, ENT_QUOTES, 'UTF-8'); ?></a></p>
                            <?php if ($ApplyError != "") { ?>
                                <p class="error"><?php echo htmlspecialchars($ApplyError, ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php } ?>
                            <form action="vacanciesV.php?job=<?php echo htmlspecialchars($Job->id, ENT_QUOTES, 'UTF-8'); ?>" method="POST" onsubmit="return validateApplication()">
                                <input type="hidden" name="jobId" value="<?php echo htmlspecialchars($Job->id, ENT_QUOTES, 'UTF-8'); ?>">
                                <label for="message">Message</label>
                                <textarea id="message" name="message" rows="4"><?php echo htmlspecialchars($Message, ENT_QUOTES, 'UTF-8'); ?></textarea>
                                <span id="MessageError" class="error"><?php echo htmlspecialchars($MessageError, ENT_QUOTES, 'UTF-8'); ?></span>
                                <input type="submit" id="submit" name="apply" value="Apply">
                            </form>
                        <?php } ?>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </body>
</html>
