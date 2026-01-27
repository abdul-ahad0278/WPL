<?php
require_once 'auth.php';
?>


<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include '../config/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    mysqli_query($conn, "DELETE FROM contact_messages WHERE id = $id");
}

header("Location: messages.php");
exit;
