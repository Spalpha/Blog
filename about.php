<?php include 'header.php'; ?>

<div class="about-hero text-center text-white mb-5 shadow-sm" style="background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%); padding: 45px 0;">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2 fw-bold text-uppercase px-3 py-1.5" style="letter-spacing: 1px; font-size: 0.75rem;">Baro Madasha</span>
        <h1 class="display-5 fw-bold text-white mb-2">Nagu Saabsan</h1>
        <p class="lead text-light mx-auto mb-0" style="max-width: 550px; font-size: 1.05rem; opacity: 0.85;">
            Baro wax dhowr ah oo ku saabsan hadafka iyo hiigsiga madal-ka SP_XMO
        </p>
    </div>
</div>

<div class="container my-5">
    <div class="row align-items-center g-5">
        <div class="col-md-5 text-center">
            <div class="logo-wrapper p-3 d-inline-block rounded-circle bg-white shadow-sm position-relative">
                <img src="sp.logo.png" alt="SP_XMO" class="img-fluid rounded-circle" style="max-width: 240px; background-color: #15181c; padding: 12px; border: 4px solid #ffc107; object-fit: cover; height: 240px; width: 240px;">
                <div class="position-absolute bottom-0 end-0 bg-warning text-dark p-2 rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; border: 3px solid #fff;">
                    <i class="fas fa-certificate fa-lg"></i>
                </div>
            </div>
        </div>
        
        <div class="col-md-7">
            <span class="text-warning fw-bold text-uppercase small" style="letter-spacing: 1.5px;">Ku Soo Dhawaada Dunida Tiknoolajiyada</span>
            <h2 class="fw-bold text-dark mt-1 mb-3 display-6" style="letter-spacing: -0.5px;">Hadafkayaga & Hiigsiga SP_XMO</h2>
            
            <div class="mb-4" style="width: 50px; height: 4px; background: #ffc107; border-radius: 2px;"></div>
            
            <p class="text-secondary fs-5 mb-4" style="line-height: 1.8; text-align: justify;">
                Boggan waxaa loo sameeyay in lagu wadaago aqoonta la xiriirta horumarinta web-ka (Web Development), naqshadaynta, iyo arrimaha casriga ah ee tiknoolajiyada. Hadafkayagu waa inaan bixinno maqaallo waxtar leh oo dhinac walba taabanaya, si kor loogu qaado fahamka bulshada ee ku aaddan isbeddelada xawaaraha ku socda ee dunida dhijitaalka ah.
            </p>
            
            <div class="row g-3 text-center mt-2">
                <div class="col-6 col-sm-4">
                    <div class="p-3 bg-light rounded-3 border-light-subtle shadow-xs">
                        <h3 class="fw-bold text-dark mb-0">1M+</h3>
                        <small class="text-muted">Active Users</small>
                    </div>
                </div>
                <div class="col-6 col-sm-4">
                    <div class="p-3 bg-light rounded-3 border-light-subtle shadow-xs">
                        <h3 class="fw-bold text-dark mb-0">100%</h3>
                        <small class="text-muted">Ammaan ah</small>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="p-3 bg-warning-subtle text-warning rounded-3 shadow-xs">
                        <h3 class="fw-bold text-dark mb-0">24/7</h3>
                        <small class="text-dark-emphasis fw-medium">Adeeg Toos Ah</small>
                    </div>
                </div>
            </div>
            
            <div class="mt-5">
                <a href="contact.php" class="btn btn-warning fw-bold text-dark px-4 py-2.5 rounded-pill shadow-sm hover-effect">
                    Nala Soo Xiriir <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Sameynta rounded corners iyo habeynta style-ka */
.bg-warning-subtle {
    background-color: #fff3cd !important;
}
.text-warning {
    color: #ffc107 !important;
}
.shadow-xs {
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}
/* Animation-ka badanka iyo sawirka */
.hover-effect {
    transition: all 0.3s ease;
}
.hover-effect:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4) !important;
}
.logo-wrapper img {
    transition: transform 0.5s ease;
}
.logo-wrapper:hover img {
    transform: scale(1.03);
}
</style>

<?php include 'footer.php'; ?>