<?php
require_once 'auth.php';
?>



<?php


include '../config/db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT image FROM projects WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if ($row && file_exists("../images/" . $row['image'])) {
    unlink("../images/" . $row['image']);
}

mysqli_query($conn, "DELETE FROM projects WHERE id=$id");

header("Location: dashboard.php");
exit;

