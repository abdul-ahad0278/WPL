<!-- HEADER FILE LOADED -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Interior Portfolio</title>

    
    <link rel="stylesheet" href="assets/css/style.css">

</head>


<body>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="navbar">
    <h1 class="logo">InteriorStudio</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="portfolio.php">Portfolio</a>
        <a href="contact.php">Contact</a>

        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <a href="admin/dashboard.php" class="admin-btn">Dashboard</a>
            <a href="admin/logout.php" class="logout-btn">Logout</a>
        <?php else: ?>
            <a href="admin/login.php" class="admin-btn">Admin Login</a>
        <?php endif; ?>
    </nav>
</header>



