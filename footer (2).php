</main>

<!-- Floating WhatsApp Button -->
<a href="https://api.whatsapp.com/send?phone=<?= STORE_PHONE; ?>&text=Halo%20Admin%20Sweet%20Chezzy%20Goguma,%20saya%20ingin%20tanya%20produk%20ubi%20ungu" 
   class="btn btn-whatsapp rounded-circle position-fixed shadow-lg d-flex align-items-center justify-content-center text-white" 
   style="bottom: 25px; right: 25px; width: 60px; height: 60px; z-index: 999; font-size: 2rem;" 
   target="_blank" 
   data-bs-toggle="tooltip" 
   data-bs-placement="left" 
   title="Chat WhatsApp Kami"
   aria-label="Hubungi via WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>

<!-- Footer -->
<footer class="footer-custom mt-5">
    <div class="container pb-4">
        <div class="row g-4">
            <!-- Col 1: Store Intro -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <div class="navbar-brand-badge me-2 shadow-sm bg-white" style="color: #5e2a84;">
                        <span>🍠</span>
                    </div>
                    <span class="fw-bold fs-4 text-white">Sweet Chezzy</span> <span class="fw-bold fs-4 text-warning">Goguma</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px;" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px;" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px;" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="https://api.whatsapp.com/send?phone=<?= STORE_PHONE; ?>" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px;" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <!-- Col 2: Kategori Populer -->
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white fw-bold mb-3">Kategori Produk</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="katalog.php?kategori=1"><i class="bi bi-chevron-right me-1 text-warning"></i> Makanan Ringan</a></li>
                </ul>
            </div>

            <!-- Col 3: Navigasi Cepat -->
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white fw-bold mb-3">Tautan Cepat</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="index.php"><i class="bi bi-chevron-right me-1 text-warning"></i> Beranda</a></li>
                    <li class="mb-2"><a href="katalog.php"><i class="bi bi-chevron-right me-1 text-warning"></i> Semua Katalog</a></li>
                    <li class="mb-2"><a href="keranjang.php"><i class="bi bi-chevron-right me-1 text-warning"></i> Keranjang Belanja</a></li>
                    <li class="mb-2"><a href="index.php#manfaat"><i class="bi bi-chevron-right me-1 text-warning"></i> Manfaat Ubi Ungu</a></li>
                    <li class="mb-2"><a href="setup.php"><i class="bi bi-chevron-right me-1 text-warning"></i> Setup Database</a></li>
                </ul>
            </div>

            <!-- Col 4: Informasi & Pembayaran -->
            <div class="col-lg-4 col-md-6">
                <h6 class="text-white fw-bold mb-3">Hubungi & Layanan Pelanggan</h6>
                <div class="small text-white-50 mb-3">
                    <div class="mb-2"><i class="bi bi-geo-alt-fill text-warning me-2"></i> UBSI Karawang, Jawa Barat</div>
                    <div class="mb-2"><i class="bi bi-whatsapp text-warning me-2"></i> +62 831-7374-2103 (Layanan Cepat WA)</div>
                    <div class="mb-2"><i class="bi bi-envelope-fill text-warning me-2"></i> info@sweetchezzygoguma.id</div>
                    <div><i class="bi bi-clock-fill text-warning me-2"></i> Buka Setiap Hari: 08.00 - 21.00 WIB</div>
                </div>

                <h6 class="text-white fw-bold mb-2">Metode Pembayaran</h6>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-dark px-2 py-1"><i class="bi bi-qr-code me-1"></i> QRIS</span>
                    <span class="badge bg-light text-dark px-2 py-1"><i class="bi bi-cash-coin me-1"></i> Bayar di Tempat (COD)</span>
                </div>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start small text-white-50">
                &copy; <?= date('Y'); ?> <strong>Sweet Chezzy Goguma</strong>. Dikembangkan untuk UMKM & Pecinta Kuliner Ubi Ungu.
            </div>
            <div class="col-md-6 text-center text-md-end small text-white-50 mt-2 mt-md-0">
                Built with <i class="bi bi-heart-fill text-danger"></i> Bootstrap 5 & PHP MySQL
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="assets/js/main.js"></script>
</body>
</html>
