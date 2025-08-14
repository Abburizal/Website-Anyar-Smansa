<!-- 404 Error Page -->
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-6">
                <div class="text-center animate__animated animate__fadeInUp">
                    
                    <!-- Error Animation -->
                    <div class="mb-5 position-relative">
                        <div class="error-bg-circle bg-light rounded-circle mx-auto mb-4 d-flex align-items-center justify-content-center position-relative" style="width: 200px; height: 200px;">
                            <div class="text-primary animate__animated animate__pulse animate__infinite" style="font-size: 6rem; font-weight: 900;">
                                404
                            </div>
                            <!-- Floating elements -->
                            <div class="position-absolute" style="top: 20px; right: 30px;">
                                <i class="fas fa-question text-warning animate__animated animate__bounce animate__infinite" style="font-size: 1.5rem;"></i>
                            </div>
                            <div class="position-absolute" style="bottom: 30px; left: 20px;">
                                <i class="fas fa-search text-info animate__animated animate__bounce animate__infinite animate__delay-1s" style="font-size: 1.2rem;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Error Message -->
                    <div class="mb-5">
                        <h1 class="display-5 fw-bold text-dark mb-3 animate__animated animate__fadeInUp animate__delay-1s">
                            Halaman Tidak Ditemukan
                        </h1>
                        <p class="lead text-muted mb-4 animate__animated animate__fadeInUp animate__delay-2s">
                            Oops! Sepertinya halaman yang Anda cari telah berpindah, dihapus, atau tidak pernah ada.
                        </p>
                        <div class="alert alert-light border-0 bg-light rounded-3 p-4 animate__animated animate__fadeInUp animate__delay-3s">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="fas fa-lightbulb text-white"></i>
                                </div>
                                <div class="text-start">
                                    <h6 class="fw-bold mb-1">Saran untuk Anda:</h6>
                                    <small class="text-muted">
                                        Periksa kembali URL atau gunakan menu navigasi untuk menemukan halaman yang Anda butuhkan.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mb-5 animate__animated animate__fadeInUp animate__delay-4s">
                        <a href="<?= BASEURL; ?>" class="btn btn-primary btn-lg px-4 py-3">
                            <i class="fas fa-home me-2"></i>
                            Kembali ke Beranda
                        </a>
                        <a href="<?= BASEURL; ?>/kontak" class="btn btn-outline-primary btn-lg px-4 py-3">
                            <i class="fas fa-envelope me-2"></i>
                            Hubungi Kami
                        </a>
                    </div>

                    <!-- Quick Links -->
                    <div class="border-top pt-4 animate__animated animate__fadeInUp animate__delay-5s">
                        <h6 class="fw-bold mb-3 text-muted">Halaman Populer:</h6>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="<?= BASEURL; ?>/tentang" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-info-circle me-1"></i>
                                Tentang Kami
                            </a>
                            <a href="<?= BASEURL; ?>/berita" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-newspaper me-1"></i>
                                Berita
                            </a>
                            <a href="<?= BASEURL; ?>/kegiatan" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-calendar-alt me-1"></i>
                                Kegiatan
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Styling -->
<style>
.error-bg-circle {
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.min-vh-100 {
    min-height: calc(100vh - 200px); /* Account for header/footer */
}

@media (max-width: 576px) {
    .error-bg-circle {
        width: 150px !important;
        height: 150px !important;
    }
    
    .error-bg-circle div {
        font-size: 4rem !important;
    }
}

/* Floating animation for question marks */
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.position-absolute i {
    animation: float 3s ease-in-out infinite;
}
</style>
    color: #007bff;
}
</style>
