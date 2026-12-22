<?php require_once __DIR__ . '/../controllers/AdminDashboardController.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../public/asset/css/admin.css">
        <title>Admin Dashboard</title>
    </head>
    <body>
        <div class="sidebar">
            <span class="brand-name">I'm IN</span>
            <a href="adminDashboard.php" class="active">Organizations</a>
            <a href="addOrganization.php">Add Organization</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="main-section">
            <div class="top-bar">
                <span class="avatar">A</span> <?php echo htmlspecialchars($AdminUsername, ENT_QUOTES, 'UTF-8'); ?>
            </div>

            <div class="card">
                <h1>Organizations</h1>
                <?php if (!$Organizations) { ?>
                    <p>No organizations added yet</p>
                <?php } else { ?>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Action</th>
                        </tr>
                        <?php foreach ($Organizations as $organization) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($organization->id, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($organization->name, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($organization->username, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($organization->email, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($organization->phone, ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <form action="adminDashboard.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this organization?')">
                                        <input type="hidden" name="organizationId" value="<?php echo htmlspecialchars($organization->id, ENT_QUOTES, 'UTF-8'); ?>">
                                        <button type="submit" name="deleteOrganization" class="danger-btn">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                <?php } ?>
            </div>
        </div>
    </body>
</html>
