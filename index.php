<?php 
// 1. Soo geli xiriirka database-ka (Kaas oo adeegsanaya $pdo)
include 'db.php';

// 2. Soo geli Header-ka qaybta sare
include 'header.php';

// Nidaamka raadinta (Search bar) oo loo baddalay PDO ammaan ah
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search)) {
    // Isticmaalka Prepared Statements ee PDO si loogu guuleysto amniga ugu sarreeya
    $sql = "SELECT * FROM posts WHERE title LIKE :search_title OR content LIKE :search_content ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'search_title'   => "%$search%",
        'search_content' => "%$search%"
    ]);

} else {
    $sql = "SELECT * FROM posts ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);
}
$posts = $stmt->fetchAll();

// 3. Soo jiid 3-da maqaal ee ugu dambeeyay ee Sidebar-ka (Habka PDO)
$sql_recent = "SELECT id, title FROM posts ORDER BY created_at DESC LIMIT 3";
$stmt_recent = $pdo->query($sql_recent);
$recent_posts = $stmt_recent->fetchAll();
?>

    <header class="blog-header text-center mb-5 shadow-sm" style="background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%); padding: 45px 0;">
        <div class="container">
            <span class="badge bg-warning text-dark mb-2 fw-bold text-uppercase px-3 py-1.5" style="letter-spacing: 1px; font-size: 0.8rem;">Ogow Wixii Cusub</span>
            <h1 class="display-5 fw-bold text-white mb-2">Ku Soo Dhawaada SP_XMO</h1>
            <p class="lead text-light mx-auto mb-0" style="max-width: 550px; font-size: 1.05rem; opacity: 0.85;">
                Waa madal lagugu diyaariyay xogaha ugu dambeeyay ee hal-abuurka, aqoonta casriga ah, iyo macluumaad maskaxdaada quudinaya.
            </p>
        </div>
    </header>

    <main class="container">
        <div class="row">
            <!-- QAYBTA BIDIX: MAQAALLADA -->
            <div class="col-lg-8">
                <?php if (count($posts) > 0): ?>
                    <?php foreach ($posts as $row): ?>
                        <article class="card mb-4 blog-card border-0 rounded-3 overflow-hidden bg-white shadow-sm">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-2 d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-primary fw-normal"><i class="fas fa-folder-open me-1"></i> Maqaal</span>
                                    <span>•</span>
                                    <span><i class="far fa-calendar-alt me-1"></i> <?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
                                </div>
                                <h2 class="card-title h3 fw-bold text-dark mb-3"><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                <p class="card-text text-secondary mb-4" style="font-size: 1.05rem; line-height: 1.7;">
                                    <?php 
                                        $text = strip_tags($row['content']);
                                        echo strlen($text) > 150 ? substr($text, 0, 150) . "..." : $text;
                                    ?>
                                </p>
                                <a href="view-post.php?id=<?php echo $row['id']; ?>" class="btn btn-warning fw-bold text-dark btn-sm px-4 py-2 rounded-pill shadow-sm hover-move">
                                    Sii Akhri <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info p-5 text-center border-0 rounded-3 shadow-sm bg-white">
                        <i class="fas fa-file-alt fa-3x mb-3 text-warning"></i>
                        <h4 class="alert-heading fw-bold">Wax maqaal ah lama helin!</h4>
                        <p class="mb-0 text-muted">Ma jiro wax maqaal ah oo u dhigma baaritaankaaga ama weli waxba lama soo dhigin.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- QAYBTA MIDIG: SIDEBAR -->
            <div class="col-lg-4">
                <div class="card p-4 mb-4 border-0 rounded-3 shadow-sm bg-white">
                    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-search me-2 text-warning"></i>Baadi Goob</h5>
                    <form action="index.php" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control border-light-subtle bg-light" placeholder="Raadi maqaal..." value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
                            <button class="btn btn-warning text-dark fw-bold" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>

                <div class="card p-4 border-0 rounded-3 shadow-sm bg-white">
                    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-fire me-2 text-danger"></i>Maqaalladii Ugu Dambeeyay</h5>
                    <div class="d-flex flex-column gap-3">
                        <?php 
                        $count = 1;
                        if (count($recent_posts) > 0): 
                            foreach ($recent_posts as $recent): 
                        ?>
                                <a href="view-post.php?id=<?php echo $recent['id']; ?>" class="text-decoration-none text-secondary d-flex gap-2 align-items-start hover-link">
                                    <span class="badge bg-danger-subtle text-danger rounded-circle p-2" style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;"><?php echo $count++; ?></span>
                                    <span class="fw-semibold small text-dark hover-warning-text"><?php echo htmlspecialchars($recent['title'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </a>
                        <?php 
                            endforeach;
                        else:
                        ?>
                            <span class="small text-muted">Weli maqaallo kale ma jiraan.</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

<style>
.blog-card { transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
.blog-card:hover { transform: translateY(-5px); box-shadow: 0 12px 24px rgba(0,0,0,0.08); }
.hover-link { transition: background 0.2s ease; p-1 rounded; }
.hover-warning-text:hover { color: #ffc107 !important; }
.hover-move { transition: transform 0.2s ease; }
.hover-move:hover { transform: translateX(4px); }
</style>

<?php include 'footer.php'; ?>