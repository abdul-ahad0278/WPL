<?php
require_once 'auth.php';
?>



<?php

include '../config/db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM projects WHERE id=$id");
$project = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $old_image = $_POST['old_image'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, "../images/" . $image);

        if (file_exists("../images/" . $old_image)) {
            unlink("../images/" . $old_image);
        }
    } else {
        $image = $old_image;
    }

    mysqli_query(
        $conn,
        "UPDATE projects SET title='$title', image='$image' WHERE id=$id"
    );

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Project</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-container">
    <h2>Edit Project</h2>

<form method="POST" enctype="multipart/form-data" class="admin-form">

    <label>Project Title</label>
    <input type="text" name="title" value="<?php echo htmlspecialchars($project['title']); ?>" required>

    <label>Current Image</label><br>
    <img src="../images/<?php echo $project['image']; ?>" style="width:200px;"><br><br>

    <label>Replace Image (optional)</label>
    <input type="file" name="image">

    <input type="hidden" name="old_image" value="<?php echo $project['image']; ?>">

    <button type="submit" name="update">Update Project</button>

</form>
</div>

</body>
</html>

