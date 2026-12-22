<?php require_once __DIR__ . '/../controllers/AddJobController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/organization.css">
        <script src="../public/asset/js/addJob.js"></script>
        <title>Add Job</title>
    </head>
    <body>
        <div class="sidebar">
            <span class="brand-name">I'm IN</span>
            <a href="dashO.php">Dashboard</a>
            <a href="addJob.php" class="active">Add Job</a>
            <a href="applicationsO.php">Applications</a>
            <a href="profileO.php">My Profile</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="main-section">
            <div class="card form-card">
                <h1>Add Job</h1>
                <form action="addJob.php" method="POST" onsubmit="return validateJob()">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($Title, ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="TitleError" class="error"><?php echo htmlspecialchars($TitleError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($JobDescription, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <span id="JobDescriptionError" class="error"><?php echo htmlspecialchars($JobDescriptionError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($Location, ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="LocationError" class="error"><?php echo htmlspecialchars($LocationError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="requiredHours">Required hours</label>
                    <input type="text" id="requiredHours" name="requiredHours" placeholder="4 hrs / week" value="<?php echo htmlspecialchars($RequiredHours, ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="RequiredHoursError" class="error"><?php echo htmlspecialchars($RequiredHoursError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <label for="vacancies">Number of vacancies</label>
                    <input type="text" id="vacancies" name="vacancies" value="<?php echo htmlspecialchars($Vacancies, ENT_QUOTES, 'UTF-8'); ?>">
                    <span id="VacanciesError" class="error"><?php echo htmlspecialchars($VacanciesError, ENT_QUOTES, 'UTF-8'); ?></span>

                    <input type="submit" id="submit" value="Add Job">
                </form>
            </div>
        </div>
    </body>
</html>
