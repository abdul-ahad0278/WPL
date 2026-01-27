<?php
require_once 'auth.php';
?>

<?php

include '../config/db.php';

// Fetch messages
$result = mysqli_query(
    $conn,
    "SELECT * FROM contact_messages ORDER BY created_at DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Messages</title>
    <link rel="stylesheet" href="/interiorportfolio/assets/css/style.css">

</head>
<body>

<div class="admin-container">

    <h2>Contact Messages</h2>

    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a 
                            href="delete_message.php?id=<?php echo $row['id']; ?>" 
                            class="delete-btn"
                            onclick="return confirm('Delete this message?');"
                        >
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No messages found.</td>
            </tr>
        <?php endif; ?>

    </table>

    <br>
    <a href="dashboard.php" class="admin-back">← Back to Dashboard</a>

</div>

</body>
</html>
