</div> <!-- Dhamaadka main-wrapper -->

<!-- FOOTER-KA CUSUB OO AAD U QURUX BADAN -->
<footer class="bg-dark text-light pt-5 pb-3 mt-5 shadow-lg" style="background: linear-gradient(180deg, #15181c 0%, #0b0c10 100%);">
    <div class="container">
        <div class="row g-4">
            
            <!-- Qaybta 1-aad: Magaca iyo Qoraalka Soo Jiidashada Leh -->
            <div class="col-lg-4 col-md-6">
                <h5 class="text-warning fw-bold mb-3 text-uppercase tracking-wider">
                    <img src="sp.logo.png" alt="Logo" width="30" height="30" class="d-inline-block align-top me-2 rounded-circle" style="object-fit: cover; background: #000; padding: 2px;">
                    SP_XMO
                </h5>
                <p class="text-secondary mb-3" style="font-size: 0.95rem; line-height: 1.7;">
                    Hoyga rasmiga ah ee hal-abuurka iyo mustaqbalka tiknoolajiyada. Maalin walba waxaan kuu diyaarinaa siraha koodhka, naqshadaynta casriga ah, iyo aqoon maskaxdaada kicinaysa. <strong class="text-warning">Ha iska ogolaan in shalayto lagaa horbmaro—maalin walba soo laabo si aad u barato wax cusub!</strong>
                </p>
                <!-- Social Media Icons -->
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle text-center" style="width: 36px; height: 36px; line-height: 24px;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle text-center" style="width: 36px; height: 36px; line-height: 24px;"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle text-center" style="width: 36px; height: 36px; line-height: 24px;"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle text-center" style="width: 36px; height: 36px; line-height: 24px;"><i class="fab fa-github"></i></a>
                </div>
            </div>

            <!-- Qaybta 2-aad: Xiriiriyaha Fudud (Quick Links) -->
            <div class="col-lg-3 col-md-6 offset-lg-1">
                <h5 class="text-white fw-bold mb-3 position-relative">Ggayaal Fudud</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-secondary text-decoration-none hover-warning"><i class="fas fa-chevron-right me-2 small text-warning"></i>Hoyga Rasmiga ah</a></li>
                    <li class="mb-2"><a href="create-post.php" class="text-secondary text-decoration-none hover-warning"><i class="fas fa-chevron-right me-2 small text-warning"></i>Qor Maqaal Cusub</a></li>
                    <li class="mb-2"><a href="about.php" class="text-secondary text-decoration-none hover-warning"><i class="fas fa-chevron-right me-2 small text-warning"></i>Nagu Saabsan</a></li>
                    <li class="mb-2"><a href="contact.php" class="text-secondary text-decoration-none hover-warning"><i class="fas fa-chevron-right me-2 small text-warning"></i>Nala Soo Xiriir</a></li>
                </ul>
            </div>

            <!-- Qaybta 3-aad: Ku Biir Maqaal kasta (Newsletter Subscription) -->
            <div class="col-lg-4 col-md-12">
                <h5 class="text-white fw-bold mb-3">La Soco Cusbooneysiinta</h5>
                <p class="text-secondary small">Ku qor email-kaaga si maqaal kasta oo cusub loogu soo diro si toos ah.</p>
                <form action="#" method="POST" class="mt-3">
                    <div class="input-group">
                        <input type="email" class="form-control bg-dark text-white border-secondary" placeholder="Email-kaaga..." required style="font-size: 0.9rem;">
                        <button class="btn btn-warning fw-bold" type="submit">Ku Biir</button>
                    </div>
                </form>
            </div>

        </div>

        <hr class="bg-secondary my-4 opacity-25">

        <!-- Qaybta Xuquuqda (Copyright) -->
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                <p class="small text-secondary mb-0">&copy; <?php echo date('Y'); ?> <span class="text-warning fw-bold">SP_XMO</span>. Xuquuqda oo dhan waa dhowran tahay.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="small text-secondary mb-0">Dunida Hal-abuurka Tignoolajiyada <i class="fas fa-rocket text-warning mx-1"></i></p>
            </div>
        </div>
    </div>
</footer>

<!-- CSS Dheeraad ah oo loogu talagalay saamaynta marka mouse-ka la dul dhigo (Hover Effects) -->
<style>
    .hover-warning:hover {
        color: #ffc107 !important;
        padding-left: 5px;
        transition: all 0.3s ease;
    }
    footer .btn-outline-light:hover {
        background-color: #ffc107;
        border-color: #ffc107;
        color: #000;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>