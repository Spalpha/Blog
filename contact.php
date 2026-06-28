<?php 
include 'header.php'; 
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Halkan mustaqbalka waxaad ku dari kartaa in fariinta database-ka lagu kaydiyo
    $msg = "<div class='alert alert-success'>Waad ku mahadsantahay farriintaada! Waan ku soo jawaabi doonaa dhowaan.</div>";
}
?>

<div class="container my-5" style="max-width: 600px;">
    <div class="card p-4 shadow-sm bg-white">
        <h2 class="fw-bold mb-4 text-center text-dark"><i class="fas fa-paper-plane text-primary me-2"></i>Nala Soo Xiriir</h2>
        <?php echo $msg; ?>
        <form action="contact.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Magacaaga</label>
                <input type="text" class="form-control" required placeholder="Geli magacaaga oo buuxa">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Email-kaaga</label>
                <input type="email" class="form-control" required placeholder="name@example.com">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Farriintaada</label>
                <textarea class="form-control" rows="5" required placeholder="Halkan ku qor farriintaada..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold">Guri Farriinta</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>