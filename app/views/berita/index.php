<!-- Hero Section -->
<div class="hero-primary text-white py-5 mb-5 rounded-3">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInLeft text-white">
                    <i class="fas fa-newspaper me-3"></i>
                    Berita Sekolah
                </h1>
                <p class="lead animate__animated animate__fadeInLeft animate__delay-1s text-white">
                    Informasi terkini seputar kegiatan dan perkembangan SMA NEGERI 1 KOTA TERNATE
                </p>
            </div>
            <div class="col-lg-4 text-center animate__animated animate__fadeInRight">
                <div class="bg-white rounded-circle p-4 d-inline-block shadow-lg">
                    <i class="fas fa-bullhorn text-primary" style="font-size: 4rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter & Search Section -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0">
                <i class="fas fa-search text-muted"></i>
            </span>
            <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari berita..." id="searchBerita">
        </div>
    </div>
    <div class="col-lg-4">
        <select class="form-select" id="filterBerita">
            <option value="">Semua Kategori</option>
            <option value="akademik">Akademik</option>
            <option value="prestasi">Prestasi</option>
            <option value="kegiatan">Kegiatan</option>
            <option value="pengumuman">Pengumuman</option>
        </select>
    </div>
</div>

<!-- Berita List -->
<div class="row g-4" id="beritaContainer">
    <?php foreach($data['berita'] as $index => $brt) : ?>
    <div class="col-lg-6 berita-item animate__animated animate__fadeInUp" data-animate-delay="<?= ($index + 1) * 0.1; ?>s">
        <div class="card border-0 shadow-sm h-100 overflow-hidden">
            <!-- Thumbnail Image -->
            <div class="position-relative">
                <img src="<?= BASEURL; ?>/img/<?= $brt['thumbnail']; ?>" 
                     class="card-img-top" 
                     alt="<?= $brt['judul']; ?>"
                     style="height: 220px; object-fit: cover; transition: transform 0.3s ease;">
                
                <!-- Overlay badges -->
                <div class="position-absolute top-0 start-0 p-3">
                    <span class="badge bg-primary">
                        <i class="fas fa-newspaper me-1"></i>
                        Berita
                    </span>
                </div>
                <div class="position-absolute top-0 end-0 p-3">
                    <span class="badge bg-dark bg-opacity-75">
                        <i class="fas fa-calendar me-1"></i>
                        <?= date('d M', strtotime($brt['tanggal_publish'])); ?>
                    </span>
                </div>
            </div>
            
            <div class="card-body p-4">
                <h5 class="card-title fw-bold mb-3">
                    <a href="<?= BASEURL; ?>/berita/detail/<?= $brt['id']; ?>" 
                       class="text-decoration-none text-dark">
                        <?= $brt['judul']; ?>
                    </a>
                </h5>
                
                <p class="text-muted mb-4"><?= substr($brt['konten'], 0, 120); ?>...</p>
                
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center text-muted small">
                        <div class="bg-primary rounded-circle p-2 me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user text-white small"></i>
                        </div>
                        <div>
                            <small class="d-block">Admin</small>
                            <small class="text-muted"><?= rand(50, 300); ?> views</small>
                        </div>
                    </div>
                    <button class="btn btn-primary btn-sm berita-detail-btn" 
                            data-berita-id="<?= $brt['id']; ?>" 
                            data-berita-title="<?= $brt['judul']; ?>">
                        <i class="fas fa-arrow-right me-1"></i>Detail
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
        <i class="fas fa-search text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
    </div>
    <h5 class="text-muted mb-2">Tidak ada berita ditemukan</h5>
    <p class="text-muted">Coba ubah kata kunci pencarian atau filter kategori</p>
</div>

<!-- Load More Button -->
<div class="text-center mt-5">
    <button class="btn btn-outline-success btn-lg px-5" id="loadMoreBtn">
        <i class="fas fa-plus me-2"></i>
        Muat Lebih Banyak
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search and Filter functionality
    const searchInput = document.getElementById('searchBerita');
    const filterSelect = document.getElementById('filterBerita');
    const beritaContainer = document.getElementById('beritaContainer');
    const emptyState = document.getElementById('emptyState');
    const beritaItems = document.querySelectorAll('.berita-item');

    function filterBerita() {
        const searchTerm = searchInput.value.toLowerCase();
        const filterValue = filterSelect.value.toLowerCase();
        let visibleCount = 0;

        beritaItems.forEach(item => {
            const title = item.querySelector('.card-title a').textContent.toLowerCase();
            const content = item.querySelector('.text-muted').textContent.toLowerCase();
            
            const matchesSearch = title.includes(searchTerm) || content.includes(searchTerm);
            const matchesFilter = filterValue === '' || title.includes(filterValue) || content.includes(filterValue);
            
            if (matchesSearch && matchesFilter) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            emptyState.classList.remove('d-none');
            beritaContainer.style.display = 'none';
        } else {
            emptyState.classList.add('d-none');
            beritaContainer.style.display = 'flex';
        }
    }

    searchInput.addEventListener('input', filterBerita);
    filterSelect.addEventListener('change', filterBerita);

    // Handle detail button clicks for berita
    const beritaDetailButtons = document.querySelectorAll('.berita-detail-btn');
    
    beritaDetailButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const beritaId = this.getAttribute('data-berita-id');
            const beritaTitle = this.getAttribute('data-berita-title');
            const originalText = this.innerHTML;
            
            // Validation
            if (!beritaId) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'ID berita tidak ditemukan',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert('ID berita tidak ditemukan');
                }
                return;
            }

            // Loading state
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading...';
            this.style.pointerEvents = 'none';
            
            // Track event (for analytics if needed)
            console.log(`Viewing detail for berita: ${beritaTitle} (ID: ${beritaId})`);
            
            // Simulate loading and redirect
            setTimeout(() => {
                // Navigate to detail page
                window.location.href = `<?= BASEURL; ?>/berita/detail/${beritaId}`;
            }, 300); // Short delay for better UX
        });

        // Add hover effects to detail buttons
        button.addEventListener('mouseenter', function() {
            if (this.style.pointerEvents !== 'none') {
                this.style.transform = 'translateY(-1px)';
                this.style.transition = 'all 0.2s ease';
                this.style.boxShadow = '0 2px 8px rgba(13, 110, 253, 0.3)';
            }
        });

        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });

    // Make berita cards clickable (entire card leads to detail)
    const beritaCards = document.querySelectorAll('.berita-item .card');
    beritaCards.forEach(card => {
        card.style.cursor = 'pointer';
        card.style.transition = 'transform 0.2s ease, box-shadow 0.2s ease';
        
        card.addEventListener('click', function(e) {
            // Only trigger if not clicking on a button or link
            if (!e.target.closest('button') && !e.target.closest('a')) {
                const detailButton = this.querySelector('.berita-detail-btn');
                if (detailButton) {
                    detailButton.click();
                }
            }
        });

        // Add hover effect to entire card
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '';
        });
    });

    // Success message for smooth UX
    if (window.location.search.includes('from=berita')) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'info',
                title: 'Kembali ke Daftar Berita',
                text: 'Anda telah kembali dari halaman detail berita',
                timer: 2000,
                showConfirmButton: false,
                position: 'top-end',
                toast: true
            });
        }
    }
});
</script>