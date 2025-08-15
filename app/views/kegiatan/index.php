<!-- Hero Section -->
<div class="hero-primary text-white py-5 mb-5 rounded-3 position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient opacity-75"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInLeft">
                    <i class="fas fa-calendar-alt me-3"></i>
                    Kegiatan Sekolah
                </h1>
                <p class="lead animate__animated animate__fadeInLeft animate__delay-1s">
                    Berbagai kegiatan menarik dan edukatif yang dilaksanakan di SMA NEGERI 1 KOTA TERNATE
                </p>
            </div>
            <div class="col-lg-4 text-center animate__animated animate__fadeInRight">
                <div class="bg-white rounded-circle p-4 d-inline-block shadow-lg">
                    <i class="fas fa-users text-primary" style="font-size: 4rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Flash Messages -->
<?php Flasher::flash(); ?>

<!-- Filter & Stats Section -->
<div class="row mb-5">
    <div class="col-lg-8">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari kegiatan..." id="searchKegiatan">
                </div>
            </div>
            <div class="col-md-6">
                <select class="form-select" id="filterKegiatan">
                    <option value="">Semua Kategori</option>
                    <option value="akademik">Akademik</option>
                    <option value="olahraga">Olahraga</option>
                    <option value="seni">Seni & Budaya</option>
                    <option value="sosial">Sosial</option>
                </select>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 bg-light-primary">
            <div class="card-body text-center p-3">
                <h6 class="fw-bold text-primary mb-1"><?= count($data['kegiatan']); ?>+</h6>
                <small class="text-muted">Total Kegiatan</small>
            </div>
        </div>
    </div>
</div>

<!-- Kegiatan Grid -->
<div class="row g-4" id="kegiatanContainer">
    <?php foreach($data['kegiatan'] as $index => $kgt) : ?>
    <div class="col-lg-4 col-md-6 kegiatan-item animate__animated animate__fadeInUp" data-animate-delay="<?= ($index + 1) * 0.1; ?>s">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden">
            <!-- Image Section -->
            <div class="position-relative">
                <img src="<?= BASEURL; ?>/img/<?= $kgt['gambar']; ?>" 
                     class="card-img-top" 
                     alt="<?= $kgt['judul']; ?>"
                     style="height: 220px; object-fit: cover; transition: transform 0.3s ease;">
                
                <!-- Overlay badges -->
                <div class="position-absolute top-0 start-0 p-3">
                    <span class="badge bg-primary">
                        <i class="fas fa-calendar me-1"></i>
                        <?= date('d M', strtotime($kgt['tanggal'])); ?>
                    </span>
                </div>
                <div class="position-absolute top-0 end-0 p-3">
                    <span class="badge bg-dark bg-opacity-75">
                        <i class="fas fa-camera me-1"></i>
                        Foto
                    </span>
                </div>
                
                <!-- Hover overlay -->
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex align-items-center justify-content-center opacity-0 hover-overlay" style="transition: opacity 0.3s ease;">
                    <div class="text-white text-center">
                        <i class="fas fa-eye fs-2 mb-2"></i>
                        <div>Lihat Detail</div>
                        <small class="mt-1 d-block">Klik untuk info lengkap</small>
                    </div>
                </div>
            </div>
            
            <!-- Content Section -->
            <div class="card-body p-4 d-flex flex-column">
                <div class="mb-3">
                    <h5 class="card-title fw-bold mb-2"><?= $kgt['judul']; ?></h5>
                    <div class="d-flex align-items-center text-muted small mb-2">
                        <i class="fas fa-clock me-2"></i>
                        <span><?= date('d F Y', strtotime($kgt['tanggal'])); ?></span>
                    </div>
                </div>
                
                <p class="card-text text-muted flex-grow-1"><?= substr($kgt['deskripsi'], 0, 120); ?>...</p>
                
                <div class="d-flex align-items-center justify-content-between mt-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary rounded-circle p-2 me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-users text-white small"></i>
                        </div>
                        <small class="text-muted"><?= $kgt['peserta'] ?? rand(50, 200); ?> peserta</small>
                    </div>
                    <button class="btn btn-primary btn-sm kegiatan-detail-btn"
                            data-kegiatan-id="<?= $kgt['id']; ?>"
                            data-kegiatan-title="<?= htmlspecialchars($kgt['judul']); ?>">
                        <i class="fas fa-arrow-right me-1"></i>Detail
                    </button>
                </div>
            </div>
            
            <!-- Action overlay on hover -->
            <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-to-top opacity-0" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); transition: opacity 0.3s ease;">
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-light flex-fill">
                        <i class="fas fa-share me-1"></i>Share
                    </button>
                    <button class="btn btn-sm btn-primary flex-fill">
                        <i class="fas fa-bookmark me-1"></i>Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Empty State -->
<div class="text-center py-5 d-none" id="emptyState">
    <div class="mb-4">
        <i class="fas fa-calendar-times text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
    </div>
    <h5 class="text-muted mb-2">Tidak ada kegiatan ditemukan</h5>
    <p class="text-muted">Coba ubah kata kunci pencarian atau filter kategori</p>
</div>

<!-- Upcoming Events Section -->
<section class="mt-5 pt-5 border-top">
    <div class="text-center mb-4">
        <h4 class="fw-bold">
            <i class="fas fa-clock text-primary me-2"></i>
            Kegiatan Mendatang
        </h4>
        <p class="text-muted">Jangan lewatkan kegiatan menarik yang akan datang</p>
    </div>
    
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 bg-light">
                <div class="card-body text-center p-4">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-trophy text-white"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Lomba Olimpiade</h6>
                    <small class="text-muted">25 Agustus 2025</small>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 bg-light">
                <div class="card-body text-center p-4">
                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-music text-white"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Festival Seni</h6>
                    <small class="text-muted">30 Agustus 2025</small>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 bg-light">
                <div class="card-body text-center p-4">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-graduation-cap text-white"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Wisuda</h6>
                    <small class="text-muted">15 September 2025</small>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search and filter functionality
    const searchInput = document.getElementById('searchKegiatan');
    const filterSelect = document.getElementById('filterKegiatan');
    const kegiatanContainer = document.getElementById('kegiatanContainer');
    const emptyState = document.getElementById('emptyState');
    const kegiatanItems = document.querySelectorAll('.kegiatan-item');

    function filterKegiatan() {
        const searchTerm = searchInput.value.toLowerCase();
        const filterValue = filterSelect.value.toLowerCase();
        let visibleCount = 0;

        kegiatanItems.forEach(item => {
            const title = item.querySelector('.card-title').textContent.toLowerCase();
            const description = item.querySelector('.card-text').textContent.toLowerCase();
            
            const matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
            const matchesFilter = filterValue === '' || title.includes(filterValue) || description.includes(filterValue);
            
            if (matchesSearch && matchesFilter) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            emptyState.classList.remove('d-none');
            kegiatanContainer.style.display = 'none';
        } else {
            emptyState.classList.add('d-none');
            kegiatanContainer.style.display = 'flex';
        }
    }

    searchInput.addEventListener('input', filterKegiatan);
    filterSelect.addEventListener('change', filterKegiatan);

    // Hover effects for cards
    const cards = document.querySelectorAll('.kegiatan-item .card');
    cards.forEach(card => {
        const img = card.querySelector('.card-img-top');
        const overlay = card.querySelector('.position-absolute.top-0.start-0.w-100.h-100');
        const actionOverlay = card.querySelector('.position-absolute.bottom-0');

        card.addEventListener('mouseenter', function() {
            if (img) img.style.transform = 'scale(1.05)';
            if (overlay) overlay.style.opacity = '1';
            if (actionOverlay) actionOverlay.style.opacity = '1';
        });

        card.addEventListener('mouseleave', function() {
            if (img) img.style.transform = 'scale(1)';
            if (overlay) overlay.style.opacity = '0';
            if (actionOverlay) actionOverlay.style.opacity = '0';
        });
    });

    // Handle detail button clicks with loading state and error handling
    const detailButtons = document.querySelectorAll('.kegiatan-detail-btn');
    
    console.log('📋 Found kegiatan detail buttons:', detailButtons.length);
    
    detailButtons.forEach((button, index) => {
        const buttonId = button.getAttribute('data-kegiatan-id');
        const buttonTitle = button.getAttribute('data-kegiatan-title');
        console.log(`🔘 Button ${index + 1}:`, { id: buttonId, title: buttonTitle });
        
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const kegiatanId = this.getAttribute('data-kegiatan-id');
            const kegiatanTitle = this.getAttribute('data-kegiatan-title');
            const originalText = this.innerHTML;
            
            console.log('🖱️ Button clicked:', { id: kegiatanId, title: kegiatanTitle });
            
            // Validation
            if (!kegiatanId || kegiatanId === '' || isNaN(kegiatanId) || parseInt(kegiatanId) <= 0) {
                console.error('❌ Validation failed:', { id: kegiatanId });
                Swal.fire({
                    icon: 'error',
                    title: 'Error Validasi!',
                    text: 'ID kegiatan tidak valid atau tidak ditemukan',
                    timer: 3000,
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#0d6efd'
                });
                return;
            }

            console.log('✅ Validation passed, proceeding with navigation...');

            // Loading state with disabled button
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Memuat...';
            this.disabled = true;
            this.style.pointerEvents = 'none';
            
            // Track event for analytics
            console.log(`🚀 Navigating to detail for kegiatan: ${kegiatanTitle} (ID: ${kegiatanId})`);
            
            // Simulate loading with timeout protection
            const loadingTimeout = setTimeout(() => {
                console.warn('⏰ Navigation timeout reached');
                // Reset button state if taking too long
                this.innerHTML = originalText;
                this.disabled = false;
                this.style.pointerEvents = '';
                
                Swal.fire({
                    icon: 'warning',
                    title: 'Timeout!',
                    text: 'Permintaan memakan waktu terlalu lama. Silakan coba lagi.',
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#0d6efd'
                });
            }, 10000); // 10 second timeout
            
            // Simulate loading and redirect
            setTimeout(() => {
                try {
                    // Clear timeout if successful
                    clearTimeout(loadingTimeout);
                    
                    // Double-check validation before navigation
                    const validIdPattern = /^[1-9]\d*$/;
                    if (validIdPattern.test(kegiatanId)) {
                        // Navigate to detail page
                        const detailUrl = `<?= BASEURL; ?>/kegiatan/detail/${kegiatanId}`;
                        console.log(`🔗 Navigating to: ${detailUrl}`);
                        window.location.href = detailUrl;
                    } else {
                        throw new Error('Invalid ID format');
                    }
                    
                } catch (error) {
                    console.error('❌ Navigation error:', error);
                    // Reset button state
                    this.innerHTML = originalText;
                    this.disabled = false;
                    this.style.pointerEvents = '';
                    
                    // Show error message
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memuat!',
                        text: 'Terjadi kesalahan saat memuat detail kegiatan. Silakan coba lagi.',
                        showConfirmButton: true,
                        confirmButtonText: 'Coba Lagi',
                        confirmButtonColor: '#0d6efd',
                        footer: '<small>Jika masalah berlanjut, hubungi administrator</small>'
                    });
                }
            }, 300); // Reduced delay for better UX
        });

        // Enhanced hover effects with transition protection
        button.addEventListener('mouseenter', function() {
            if (!this.disabled && this.style.pointerEvents !== 'none') {
                this.style.transform = 'translateY(-1px)';
                this.style.boxShadow = '0 4px 8px rgba(13, 110, 253, 0.3)';
                this.style.transition = 'all 0.2s ease';
            }
        });

        button.addEventListener('mouseleave', function() {
            if (!this.disabled) {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '';
            }
        });
    });

    // Make cards clickable (entire card leads to detail)
    const cards = document.querySelectorAll('.kegiatan-item .card');
    cards.forEach(card => {
        card.style.cursor = 'pointer';
        
        card.addEventListener('click', function(e) {
            // Only trigger if not clicking on a button or link
            if (!e.target.closest('button') && !e.target.closest('a')) {
                const detailButton = this.querySelector('.kegiatan-detail-btn');
                if (detailButton) {
                    detailButton.click();
                }
            }
        });
    });

    // Search and filter functionality
    const searchInput = document.getElementById('searchKegiatan');
    const filterSelect = document.getElementById('filterKegiatan');
    const kegiatanItems = document.querySelectorAll('.kegiatan-item');
    const emptyState = document.getElementById('emptyState');

    function filterKegiatan() {
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
        const selectedFilter = filterSelect ? filterSelect.value.toLowerCase() : '';
        let visibleCount = 0;

        kegiatanItems.forEach(item => {
            const title = item.querySelector('.card-title').textContent.toLowerCase();
            const description = item.querySelector('.card-text').textContent.toLowerCase();
            
            const matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);
            const matchesFilter = selectedFilter === '' || title.includes(selectedFilter);

            if (matchesSearch && matchesFilter) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        // Show/hide empty state
        if (emptyState) {
            if (visibleCount === 0) {
                emptyState.classList.remove('d-none');
            } else {
                emptyState.classList.add('d-none');
            }
        }
    }

    // Add event listeners for search and filter
    if (searchInput) {
        searchInput.addEventListener('input', filterKegiatan);
    }
    
    if (filterSelect) {
        filterSelect.addEventListener('change', filterKegiatan);
    }
});
</script>