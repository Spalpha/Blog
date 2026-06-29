<?php 
// 1. Soo geli xiriirka database-ka (oo adeegsanaya $pdo)
include 'db.php'; 

// 2. Soo geli Header-ka qaybta sare
include 'header.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';
    
    if(!empty($title) && !empty($content)) {
        try {
            // Isticmaalka Prepared Statements ee PDO si loogu guuleysto amniga ugu sarreeya
            $sql = "INSERT INTO posts (title, content) VALUES (:title, :content)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'title' => $title,
                'content' => $content
            ]);
            
            $message = "<div class='alert alert-warning border-0 text-dark fw-bold shadow-sm bg-warning-subtle mb-4'>
                            <i class='fas fa-check-circle me-2 text-warning'></i>Maqaalka waa la daabacay si guul leh! 
                            <a href='index.php' class='text-dark text-decoration-underline ms-2'>Eeg Bogga Hore</a>
                        </div>";
            // Loo nadiifiyo foomka guusha ka dib
            $title = "";
            $content = "";
        } catch (\PDOException $e) {
            $message = "<div class='alert alert-danger border-0 text-danger fw-bold shadow-sm bg-danger-subtle mb-4'>
                            <i class='fas fa-times-circle me-2'></i>Khalad ayaa dhacay: " . $e->getMessage() . "
                        </div>";
        }
    } else {
        $message = "<div class='alert alert-warning border-0 text-dark fw-bold shadow-sm bg-warning-subtle mb-4'>
                        <i class='fas fa-exclamation-triangle me-2 text-warning'></i>Fadlan buuxi meelaha bannaan oo dhan!
                    </div>";
    }
}
?>

<div class="create-hero text-center text-white mb-5 shadow-sm" style="background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%); padding: 45px 0;">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2 fw-bold text-uppercase px-3 py-1.5" style="letter-spacing: 1px; font-size: 0.75rem;">Hal-abuurkaaga</span>
        <h1 class="display-6 fw-bold text-white mb-2">Qor Maqaal Cusub</h1>
        <p class="lead text-light mx-auto mb-0" style="max-width: 550px; font-size: 1.02rem; opacity: 0.85;">
            La wadaag akhristayaashaada fikradahaaga, koodhkaaga, iyo khibradaada tiknoolajiyada.
        </p>
    </div>
</div>

<div class="container my-5" style="max-width: 750px;">
    <div class="card p-5 border-0 rounded-4 shadow-sm bg-white">
        
        <?php echo $message; ?>

        <form action="create-post.php" method="POST">
            <div class="mb-4">
                <label for="title" class="form-label fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="fas fa-heading text-warning"></i> Cinwaanka Maqaalka (Title)
                </label>
                <input type="text" class="form-control border-light-subtle bg-light p-3 rounded-3" id="title" name="title" required placeholder="Geli cinwaan soo jiidasho leh..." value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>">
            </div>
            
            <div class="mb-4">
                <label for="content" class="form-label fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="fas fa-file-alt text-warning"></i> Muxuunka / Qoraalka Maqaalka
                </label>
                <textarea class="form-control border-light-subtle bg-light p-3 rounded-3" id="content" name="content" rows="10" required placeholder="Halkan ku qor nuxurka maqaalkaaga oo faahfaahsan..."><?php echo isset($content) ? htmlspecialchars($content) : ''; ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-warning w-100 fw-bold text-dark p-3 rounded-pill shadow-sm mt-3 hover-effect">
                Daabac Maqaalka Toos <i class="fas fa-paper-plane ms-2"></i>
            </button>
        </form>
    </div>
</div>

<style>
/* Sameynta wareega rasmiga ah */
.rounded-4 {
    border-radius: 1rem !important;
}
.bg-warning-subtle {
    background-color: #fff3cd !important;
}
.text-warning {
    color: #ffc107 !important;
}
/* Focus effects marka wax la qorayo si qofku ugu raaxaysto */
.form-control {
    font-size: 1.05rem;
    color: #333 !important;
    transition: all 0.2s ease-in-out;
}
.form-control:focus {
    border-color: #ffc107 !important;
    background-color: #fff !important;
    box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.2) !important;
}
/* Animation-ka badanka */
.hover-effect {
    transition: all 0.3s ease;
}
.hover-effect:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4) !important;
}
</style>

<?php include 'footer.php'; ?>