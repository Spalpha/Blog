<?php 
include 'header.php'; 
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Halkan mustaqbalka waxaad ku dari kartaa in fariinta database-ka lagu kaydiyo
    $msg = "<div class='alert alert-warning border-0 text-dark fw-bold shadow-sm bg-warning-subtle mb-4'><i class='fas fa-check-circle me-2 text-warning'></i>Waad ku mahadsantahay farriintaada! Waan ku soo jawaabi doonaa dhowaan.</div>";
}
?>

<!-- JILBAABKA SARE / HERO GRADIENT -->
<div class="contact-hero text-center text-white mb-5 shadow-sm" style="background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%); padding: 40px 0;">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2 fw-bold text-uppercase px-3 py-1.5" style="letter-spacing: 1px; font-size: 0.75rem;">Nala Soo Xiriir</span>
        <h2 class="h4 fw-normal text-light-50 mb-0">Ma haysaa wax su'aal ama fikrad ah? Noo soo qor</h2>
    </div>
</div>

<div class="container my-5" style="max-width: 650px;">
    <!-- KAADHDHA FOOMKA -->
    <div class="card p-5 border-0 rounded-4 shadow-sm bg-white">
        <h2 class="fw-bold mb-3 text-center text-dark" style="letter-spacing: -0.5px;">
            <i class="fas fa-paper-plane text-warning me-2"></i>Nala Soo Xiriir
        </h2>
        
        <!-- Xariiq Qurxoon -->
        <div class="mb-4 mx-auto" style="width: 50px; height: 4px; background: #ffc107; border-radius: 2px;"></div>
        
        <?php echo $msg; ?>
        
        <form action="contact.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Magacaaga (Your name)</label>
                <input type="text" class="form-control border-light-subtle bg-light p-2.5 rounded-3" required placeholder="Enter your full name.">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Email-kaaga (Your email)</label>
                <input type="email" class="form-control border-light-subtle bg-light p-2.5 rounded-3" required placeholder="name@example.com">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary">Farriintaada (Your message)</label>
                <textarea class="form-control border-light-subtle bg-light p-2.5 rounded-3" rows="5" required placeholder="Write your message here..."></textarea>
            </div>
            
            <!-- Badanka oo loo baddalay Jaalaha/Dahabiga SP_XMO -->
            <button type="submit" class="btn btn-warning w-100 fw-bold text-dark p-3 rounded-pill shadow-sm mt-3 hover-effect">
                Send Message <i class="fas fa-paper-plane ms-1"></i>
            </button>
        </form>
    </div>
</div>

<style>
/* Sameynta rounded corners iyo habeynta badanka */
.rounded-4 {
    border-radius: 1rem !important;
}
.bg-warning-subtle {
    background-color: #fff3cd !important;
}
.text-warning {
    color: #ffc107 !important;
}
/* Animation-ka badanka */
.hover-effect {
    transition: all 0.3s ease;
}
.hover-effect:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4) !important;
}
.form-control:focus {
    border-color: #ffc107 !important;
    box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25) !important;
}
</style>

<?php include 'footer.php'; ?>