<?php 
// 1. Soo geli xiriirka database-ka (oo adeegsanaya $pdo)
include 'db.php';

// 2. Soo geli Header-ka qaybta sare
include 'header.php'; 

// Soo jiid id-ga maqaalka la gujiyay
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Isticmaalka Prepared Statements ee PDO
$sql = "SELECT * FROM posts WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$post = $stmt->fetch();
?>

<!-- JILBAABKA SARE / BREADCRUMB BACKGROUND -->
<div class="post-hero text-center text-white mb-5 shadow-sm" style="background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%); padding: 40px 0;">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2 fw-bold text-uppercase px-3 py-1.5" style="letter-spacing: 1px; font-size: 0.75rem;">Akhris Wanaagsan</span>
        <h2 class="h4 fw-normal text-light-50 mb-0">Madasha Maqaallada SP_XMO</h2>
    </div>
</div>

<div class="container my-5" style="max-width: 850px;">
    <?php if ($post): ?>
        <!-- KAADHDHA MAQAALKA -->
        <article class="card border-0 rounded-4 shadow-sm overflow-hidden bg-white">
            <div class="card-body p-5">
                
                <!-- Taariikhda iyo Nooca Maqaalka -->
                <div class="text-muted small mb-3 d-flex align-items-center gap-2">
                    <span class="badge bg-warning-subtle text-warning fw-bold px-2.5 py-1" style="font-size: 0.8rem;">
                        <i class="fas fa-feather-alt me-1"></i> Qoraal dhab ah
                    </span>
                    <span>•</span>
                    <span class="text-secondary"><i class="far fa-calendar-alt me-1"></i> <?php echo date('F d, Y', strtotime($post['created_at'])); ?></span>
                </div>
                
                <!-- Cinwaanka Weyn -->
                <h1 class="display-6 fw-bold text-dark mb-4" style="line-height: 1.3; letter-spacing: -0.5px;">
                    <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>
                </h1>
                
                <!-- Xariiq Qurxoon -->
                <div class="mb-4" style="width: 60px; height: 4px; background: #ffc107; border-radius: 2px;"></div>
                
                <!-- Nuxurka Qoraalka (Content) -->
                <div class="post-content text-secondary fs-5" style="line-height: 1.85; font-family: 'Segoe UI', Roboto, sans-serif;">
                    <?php echo nl2br(htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8')); ?>
                </div>
                
                <!-- Badanka dib loogu laabanayo -->
                <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center">
                    <a href="index.php" class="btn btn-warning fw-bold text-dark px-4 py-2 rounded-pill shadow-sm hover-move">
                        <i class="fas fa-arrow-left me-2"></i> Ku laabo Hoyga
                    </a>
                    <span class="text-muted small">Mahadsanid!</span>
                </div>

            </div>
        </article>
    <?php else: ?>
        <!-- QAABKA QALADKA MARKA MAQAALKA LA WAAYO -->
        <div class="alert alert-danger p-5 text-center border-0 rounded-4 shadow-sm bg-white">
            <div class="mb-3">
                <i class="fas fa-exclamation-triangle fa-3x text-danger animate-bounce"></i>
            </div>
            <h4 class="alert-heading fw-bold text-dark">Maqaalka lama helin!</h4>
            <p class="mb-4 text-muted">Maqaalka aad raadinayso ma jiro, waa la beddelay ciwaankiisa ama gabi ahaanba waa la tirtiray.</p>
            <a href="index.php" class="btn btn-warning fw-bold text-dark px-4 py-2 rounded-pill shadow-sm">
                <i class="fas fa-home me-2"></i> Ku laabo Hoyga
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
/* Sameynta Animation fudud marka mouse-ka la dul dhigo badanka */
.hover-move { 
    transition: all 0.3s ease; 
}
.hover-move:hover { 
    transform: translateX(-5px); 
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4) !important;
}
/* Qurxinta qoraalka dhexdiisa si uu akhristuhu ugu raaxaysto */
.post-content {
    color: #333d47 !important;
    white-space: pre-wrap;
}
.rounded-4 {
    border-radius: 1rem !important;
}
.bg-warning-subtle {
    background-color: #fff3cd !important;
}
.text-warning {
    color: #ffc107 !important;
}
</style>

<?php include 'footer.php'; ?>