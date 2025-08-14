<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb bg-light rounded-3 px-3 py-2">
        <li class="breadcrumb-item">
            <a href="<?= BASEURL; ?>" class="text-decoration-none">
                <i class="fas fa-home me-1"></i>Beranda
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?= BASEURL; ?>/berita" class="text-decoration-none">Berita</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Detail</li>
    </ol>
</nav>

<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <article class="card border-0 shadow-sm mb-4">
            <!-- Article Header -->
            <div class="card-header bg-transparent border-0 p-4 pb-0">
                <div class="d-flex align-items-center mb-3">
                    <span class="badge bg-success me-2">
                        <i class="fas fa-newspaper me-1"></i>Berita
                    </span>
                    <span class="text-muted small">
                        <i class="fas fa-calendar me-1"></i>
                        <?= date('d F Y', strtotime($data['berita']['tanggal_publish'])); ?>
                    </span>
                </div>
                <h1 class="card-title fw-bold mb-3 animate__animated animate__fadeInUp">
                    <?= $data['berita']['judul']; ?>
                </h1>
                <div class="d-flex align-items-center text-muted small mb-3">
                    <div class="d-flex align-items-center me-4">
                        <i class="fas fa-user me-2"></i>
                        <span>Admin SMA NEGERI 1 KOTA TERNATE</span>
                    </div>
                    <div class="d-flex align-items-center me-4">
                        <i class="fas fa-clock me-2"></i>
                        <span><?= date('H:i', strtotime($data['berita']['tanggal_publish'])); ?> WIT</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-eye me-2"></i>
                        <span><?= rand(100, 500); ?> views</span>
                    </div>
                </div>
            </div>

            <!-- Article Image -->
            <div class="px-4">
                <div class="position-relative rounded-3 overflow-hidden animate__animated animate__fadeInUp animate__delay-1s">
                    <img src="<?= BASEURL; ?>/img/<?= $data['berita']['thumbnail']; ?>" 
                         class="img-fluid w-100" 
                         alt="<?= $data['berita']['judul']; ?>"
                         style="height: 400px; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-to-top">
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-light opacity-75">
                                <i class="fas fa-share me-1"></i>Share
                            </button>
                            <button class="btn btn-sm btn-light opacity-75">
                                <i class="fas fa-bookmark me-1"></i>Simpan
                            </button>
                            <button class="btn btn-sm btn-light opacity-75">
                                <i class="fas fa-print me-1"></i>Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Article Content -->
            <div class="card-body p-4">
                <div class="content-text animate__animated animate__fadeInUp animate__delay-2s" style="line-height: 1.8; font-size: 1.1rem;">
                    <?= nl2br($data['berita']['konten']); ?>
                </div>

                <!-- Tags -->
                <div class="mt-4 pt-3 border-top">
                    <h6 class="fw-bold mb-2">Tags:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-light text-dark">Berita Sekolah</span>
                        <span class="badge bg-light text-dark">SMA Ternate</span>
                        <span class="badge bg-light text-dark">Pendidikan</span>
                        <span class="badge bg-light text-dark">Maluku Utara</span>
                    </div>
                </div>

                <!-- Social Share -->
                <div class="mt-4 pt-3 border-top">
                    <h6 class="fw-bold mb-3">Bagikan Artikel:</h6>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-facebook-f me-1"></i>Facebook
                        </button>
                        <button class="btn btn-outline-info btn-sm">
                            <i class="fab fa-twitter me-1"></i>Twitter
                        </button>
                        <button class="btn btn-outline-success btn-sm">
                            <i class="fab fa-whatsapp me-1"></i>WhatsApp
                        </button>
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-link me-1"></i>Copy Link
                        </button>
                    </div>
                </div>
            </div>
        </article>

        <!-- Navigation -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="<?= BASEURL; ?>/berita" class="btn btn-outline-success">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Berita
            </a>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                    <i class="fas fa-print me-1"></i>Print
                </button>
                <button class="btn btn-sm btn-outline-secondary" onclick="sharePage()">
                    <i class="fas fa-share me-1"></i>Share
                </button>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Related Articles -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0 p-4 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-newspaper text-success me-2"></i>
                    Berita Terkait
                </h6>
            </div>
            <div class="card-body p-4 pt-3">
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action border-0 px-0 py-3">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-light rounded" style="width: 60px; height: 60px; background-image: url('<?= BASEURL; ?>/img/logo_sma1_ternate.jpg'); background-size: cover; background-position: center;"></div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold small">Prestasi Siswa dalam Olimpiade Sains</h6>
                                <small class="text-muted">12 Agustus 2025</small>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action border-0 px-0 py-3">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-light rounded" style="width: 60px; height: 60px; background-image: url('<?= BASEURL; ?>/img/logo_sma1_ternate.jpg'); background-size: cover; background-position: center;"></div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold small">Penerimaan Siswa Baru 2025/2026</h6>
                                <small class="text-muted">10 Agustus 2025</small>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action border-0 px-0 py-3">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-light rounded" style="width: 60px; height: 60px; background-image: url('<?= BASEURL; ?>/img/logo_sma1_ternate.jpg'); background-size: cover; background-position: center;"></div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 fw-bold small">Kegiatan Bakti Sosial Siswa</h6>
                                <small class="text-muted">8 Agustus 2025</small>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Contact -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white border-0 p-4">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-phone me-2"></i>
                    Kontak Cepat
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success rounded-circle p-2 me-3">
                        <i class="fas fa-phone text-white small"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Telepon</small>
                        <span class="fw-bold">(0921) 123456</span>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-info rounded-circle p-2 me-3">
                        <i class="fas fa-envelope text-white small"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Email</small>
                        <span class="fw-bold">info@sma1ternate.sch.id</span>
                    </div>
                </div>
                <a href="<?= BASEURL; ?>/kontak" class="btn btn-primary btn-sm w-100">
                    <i class="fas fa-envelope me-1"></i>Hubungi Kami
                </a>
            </div>
        </div>

        <!-- School Stats -->
        <div class="card border-0 bg-light">
            <div class="card-body p-4 text-center">
                <h6 class="fw-bold mb-3">SMA NEGERI 1 KOTA TERNATE</h6>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="fw-bold text-primary">1000+</div>
                        <small class="text-muted">Siswa</small>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold text-success">75+</div>
                        <small class="text-muted">Guru</small>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold text-warning">40+</div>
                        <small class="text-muted">Tahun</small>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold text-info">100+</div>
                        <small class="text-muted">Prestasi</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function sharePage() {
    if (navigator.share) {
        navigator.share({
            title: '<?= $data['berita']['judul']; ?>',
            text: 'Baca berita terbaru dari SMA NEGERI 1 KOTA TERNATE',
            url: window.location.href
        });
    } else {
        // Fallback: copy to clipboard
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Link berhasil disalin ke clipboard!');
        });
    }
}
</script>