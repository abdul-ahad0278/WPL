<?php
session_start();
include 'config/db.php';
include 'includes/header.php';

$result = mysqli_query($conn, "
    SELECT projects.*, categories.name AS category
FROM projects
LEFT JOIN categories ON projects.category_id = categories.id
ORDER BY projects.id DESC

");

?>

<section class="portfolio-page">
    <div class="container">

        <h1>Our Interior Projects</h1>
        <p class="subtitle">
            High-quality 3D interior renders and planning solutions.
        </p>

    

       <?php if (mysqli_num_rows($result) > 0): ?>
    <div class="portfolio-grid">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="portfolio-card">
                <img 
                    src="images/<?php echo htmlspecialchars($row['image']); ?>" 
                    alt="<?php echo htmlspecialchars($row['title']); ?>"
                    onclick="openLightbox(this.src)"
                >
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p style="text-align:center;">No projects available.</p>
<?php endif; ?>



        </div>

    </div>
</section>

<!-- Lightbox -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <span class="close">&times;</span>
    <img id="lightbox-img">
</div>

<?php include 'includes/footer.php'; ?>



