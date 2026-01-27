<?php
require_once 'auth.php';
?>


<?php
include '../config/db.php';

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $category_id = $_POST['category_id'];

    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../images/" . $image);

    if (empty($category_id)) {
    die("Category is required");
}

    $stmt = $conn->prepare(
        "INSERT INTO projects (title, image, category_id) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("ssi", $title, $image, $category_id);

    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}


?>

<!DOCTYPE html>
<html>
<head>

    <link rel="stylesheet" href="../assets/css/style.css">

    <title>Add Project</title>
</head>
<body>

<div class="admin-container">

    <h2>Add New Project</h2>

    <form method="POST" enctype="multipart/form-data" class="admin-form">



    <label>Project Category</label>
<select name="category_id" required>
    <option value="">Select Category</option>
    <?php
    $cats = mysqli_query($conn, "SELECT * FROM categories");
    while ($cat = mysqli_fetch_assoc($cats)) {
        echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
    }
    ?>
</select>

<label>Project Title</label>
<input type="text" name="title" required>


    <label>Project Image</label>
    <input type="file" name="image" accept="image/*" required onchange="previewImage(event)">

    <div class="preview-box">
        <img id="preview" style="display:none;">
    </div>

<button type="submit" name="submit">Upload Project</button>



</form>
</div>


</body>
</html>

<script>
function previewImage(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = 'block';
}
</script>

