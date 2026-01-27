<?php
require_once 'auth.php';
?>



<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>


<?php
include '../config/db.php';
$result = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | InteriorStudio</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    

</head>
<body>

<div class="admin-container">

    <h2>Admin Dashboard</h2>

    <!-- ADMIN ACTIONS -->
    <div class="admin-actions">
        <a href="add.php"> Add Project</a>
        <a href="messages.php"> View Messages</a>
        <a href="../portfolio.php"> View Website</a>
        <a href="logout.php" class="danger"> Logout</a>
    </div>

    <!-- PROJECT TABLE -->
    <div class="admin-table">
        <h3>Projects</h3>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td>
                            <img src="../images/<?= $row['image'] ?>" width="80">
                        </td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                            <a href="delete.php?id=<?= $row['id'] ?>"
                               onclick="return confirm('Delete this project?');"
                               class="danger-link">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center;">No projects found</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>

</html>


