<?php 
include 'db.php';
include 'header.php'; 

// Soo jiid id-ga maqaalka la gujiyay
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM posts WHERE id = $id";
$result = $conn->query($sql);
$post = ($result && $result->num_rows > 0) ? $result->fetch_assoc() : null;
?>

<div class="container my-5" style="max-width: 800px;">
    <?php if ($post): ?>
        <article class="bg-white p-5 rounded shadow-sm">
            <div class="text-muted small mb-3">
                <i class="far fa-calendar-alt me-1"></i> <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
            </div>
            <h1 class="fw-bold text-dark mb-4"><?php echo htmlspecialchars($post['title']); ?></h1>
            <hr>
            <div class="text-secondary fs-5" style="line-height: 1.8;">
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
            </div>
            <div class="mt-5">
                <a href="index.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Ku laabo Hoyga</a>
            </div>
        </article>
    <?php else: ?>
        <div class="alert alert-danger text-center">Maqaalkan lama helin ama waa la tirtiray!</div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>