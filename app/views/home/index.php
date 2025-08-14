<!-- Hero Section -->
<div class="hero-primary text-white py-5 mb-5 rounded-3 position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient opacity-75"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInLeft">
                    Selamat Datang di SMA NEGERI 1 KOTA TERNATE
                </h1>
                <p class="lead mb-4 animate__animated animate__fadeInLeft animate__delay-1s">
                    Assalamu'alaikum Warahmatullahi Wabarakatuh<br>
                    Website ini kami hadirkan sebagai media komunikasi dan informasi bagi seluruh warga sekolah dan masyarakat luas untuk mengenal seluruh kegiatan dan fasilitas sekolah kami.
                </p>
                <div class="d-flex gap-3 animate__animated animate__fadeInUp animate__delay-2s">
                    <a href="<?= BASEURL; ?>/tentang" class="btn btn-light btn-lg px-4">
                        <i class="fas fa-info-circle me-2"></i>Tentang Kami
                    </a>
                    <a href="<?= BASEURL; ?>/kontak" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-envelope me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center animate__animated animate__fadeInRight animate__delay-1s">
                <div class="position-relative">
                    <img src="<?= BASEURL; ?>/img/logo_sma1_ternate.jpg" 
                         class="img-fluid rounded-circle shadow-lg" 
                         alt="Logo SMA Negeri 1 Kota Ternate"
                         style="width: 250px; height: 250px; object-fit: cover; border: 5px solid rgba(255,255,255,0.3);">
                    <div class="position-absolute bottom-0 end-0 bg-light rounded-circle p-2 shadow">
                        <i class="fas fa-graduation-cap text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="row mb-5">
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100 text-center animate__animated animate__fadeInUp" data-animate-delay="0.1s">
            <div class="card-body p-4">
                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-users text-white fs-4"></i>
                </div>
                <h4 class="fw-bold text-primary">1000+</h4>
                <p class="text-muted mb-0">Siswa Aktif</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100 text-center animate__animated animate__fadeInUp" data-animate-delay="0.2s">
            <div class="card-body p-4">
                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-chalkboard-teacher text-white fs-4"></i>
                </div>
                <h4 class="fw-bold text-success">75+</h4>
                <p class="text-muted mb-0">Guru Profesional</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100 text-center animate__animated animate__fadeInUp" data-animate-delay="0.3s">
            <div class="card-body p-4">
                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-trophy text-white fs-4"></i>
                </div>
                <h4 class="fw-bold text-success">50+</h4>
                <p class="text-muted mb-0">Prestasi</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100 text-center animate__animated animate__fadeInUp" data-animate-delay="0.4s">
            <div class="card-body p-4">
                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-building text-white fs-4"></i>
                </div>
                <h4 class="fw-bold text-secondary">30+</h4>
                <p class="text-muted mb-0">Ruang Kelas</p>
            </div>
        </div>
    </div>
</div>

<!-- Kegiatan Terbaru Section -->
<section class="mb-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-2">
                <i class="fas fa-calendar-alt text-primary me-2"></i>
                Kegiatan Terbaru
            </h3>
            <p class="text-muted mb-0">Berbagai kegiatan menarik yang dilaksanakan di sekolah kami</p>
        </div>
        <a href="<?= BASEURL; ?>/kegiatan" class="btn btn-outline-primary">
            <i class="fas fa-arrow-right me-2"></i>Lihat Semua
        </a>
    </div>
    
    <div class="row g-4">
        <?php foreach($data['kegiatan'] as $index => $kgt) : ?>
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 animate__animated animate__fadeInUp" data-animate-delay="<?= ($index + 1) * 0.1; ?>s">
                <div class="position-relative overflow-hidden">
                    <img src="<?= BASEURL; ?>/img/<?= $kgt['gambar']; ?>" 
                         class="card-img-top" 
                         alt="<?= $kgt['judul']; ?>"
                         style="height: 200px; object-fit: cover; transition: transform 0.3s ease;">
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge bg-primary">
                            <i class="fas fa-calendar me-1"></i>
                            <?= date('d M', strtotime($kgt['tanggal'])); ?>
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-2"><?= $kgt['judul']; ?></h5>
                    <p class="text-muted small mb-2">
                        <i class="fas fa-clock me-1"></i>
                        <?= date('d M Y', strtotime($kgt['tanggal'])); ?>
                    </p>
                    <p class="card-text text-muted"><?= substr($kgt['deskripsi'], 0, 100); ?>...</p>
                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <span class="badge bg-light-primary text-primary">
                            <i class="fas fa-tag me-1"></i>Kegiatan
                        </span>
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye me-1"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Berita Terbaru Section -->
<section class="mb-5">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-2">
                <i class="fas fa-newspaper text-success me-2"></i>
                Berita Terbaru
            </h3>
            <p class="text-muted mb-0">Informasi terkini seputar kegiatan dan perkembangan sekolah</p>
        </div>
        <a href="<?= BASEURL; ?>/berita" class="btn btn-outline-success">
            <i class="fas fa-arrow-right me-2"></i>Lihat Semua
        </a>
    </div>
    
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <?php foreach($data['berita'] as $index => $brt) : ?>
            <div class="list-group-item list-group-item-action border-0 p-4 animate__animated animate__fadeInLeft" data-animate-delay="<?= ($index + 1) * 0.1; ?>s">
                <div class="d-flex align-items-start">
                    <!-- Thumbnail Image -->
                    <div class="me-3 flex-shrink-0">
                        <img src="<?= BASEURL; ?>/img/<?= $brt['thumbnail']; ?>" 
                             class="rounded-3 shadow-sm" 
                             alt="<?= $brt['judul']; ?>"
                             style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex w-100 justify-content-between align-items-start mb-2">
                            <h5 class="mb-1 fw-bold"><?= $brt['judul']; ?></h5>
                            <span class="badge bg-light-secondary text-secondary">
                                <i class="fas fa-calendar me-1"></i>
                                <?= date('d M', strtotime($brt['tanggal_publish'])); ?>
                            </span>
                        </div>
                        <p class="mb-2 text-muted"><?= substr($brt['konten'], 0, 120); ?>...</p>
                        <div class="d-flex align-items-center justify-content-between">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>Admin • 
                                <i class="fas fa-eye me-1"></i><?= rand(50, 200); ?> views
                            </small>
                            <a href="#" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-arrow-right me-1"></i>Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php if($index < count($data['berita']) - 1): ?>
            <hr class="m-0">
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>