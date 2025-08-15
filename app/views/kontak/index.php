<div class="container my-5">
    <!-- Flash Messages -->
    <div class="row">
        <div class="col-12">
            <?php Flasher::flash(); ?>
        </div>
    </div>
    
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 text-secondary mb-3">
                <i class="fas fa-envelope me-3"></i>Hubungi Kami
            </h1>
            <p class="lead text-muted">Sampaikan pertanyaan, saran, atau masukan Anda kepada kami</p>
            <hr class="w-25 mx-auto border-secondary">
        </div>
    </div>
    
    <div class="row g-5">
        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white">
                    <h4 class="mb-0"><i class="fas fa-paper-plane me-2"></i>Kirim Pesan</h4>
                </div>
                <div class="card-body p-4">
                    <form id="contactForm" action="<?= BASEURL; ?>/kontak/kirim" method="post">
                        <!-- CSRF Token - Temporary disabled for debugging -->
                        <!-- <input type="hidden" name="csrf_token" value="<?= $data['csrf_token'] ?? ''; ?>"> -->
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label fw-bold">
                                    <i class="fas fa-user text-secondary me-2"></i>Nama Lengkap
                                </label>
                                <input type="text" class="form-control form-control-lg" id="nama" name="nama" 
                                       placeholder="Masukkan nama lengkap Anda" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-bold">
                                    <i class="fas fa-envelope text-secondary me-2"></i>Alamat Email
                                </label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" 
                                       placeholder="nama@email.com" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subjek" class="form-label fw-bold">
                                <i class="fas fa-tag text-secondary me-2"></i>Subjek
                            </label>
                            <input type="text" class="form-control form-control-lg" id="subjek" name="subjek" 
                                   placeholder="Topik pesan Anda" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="pesan" class="form-label fw-bold">
                                <i class="fas fa-comment text-secondary me-2"></i>Pesan
                            </label>
                            <textarea class="form-control" id="pesan" name="pesan" rows="6" 
                                      placeholder="Tuliskan pesan Anda di sini..." required></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" id="submitBtn" class="btn btn-secondary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Contact Information & Map -->
        <div class="col-lg-5">
            <!-- Contact Information Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Lokasi Sekolah</h4>
                </div>
                <div class="card-body p-4">
                    <!-- Alamat -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-success mb-2">
                            <i class="fas fa-building text-success me-2"></i>Alamat Lengkap
                        </h6>
                        <p class="mb-0 text-muted">
                            Jl. KH. Dewantoro Hadjar Dewantara No.199<br>
                            Takoma, Kec. Ternate Tengah<br>
                            Kota Ternate, Maluku Utara
                        </p>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Telepon</small>
                                    <div class="fw-bold">(0921) 123456</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <div class="bg-danger text-white rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Email</small>
                                    <div class="fw-bold">info@sma1ternate.sch.id</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning text-white rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <small class="text-muted">Jam Operasional</small>
                                    <div class="fw-bold">Senin - Jumat, 07:00 - 15:00 WIT</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Google Maps -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-map me-2"></i>Peta Lokasi</h6>
                </div>
                <div class="card-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.674!2d127.368!3d0.7743!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x329d6c8c5e9a7b8d%3A0x7d9e1f2a3b4c5e6f!2sJl.%20KH.%20Dewantoro%20Hadjar%20Dewantara%2C%20Takoma%2C%20Kec.%20Ternate%20Tengah%2C%20Kota%20Ternate%2C%20Maluku%20Utara!5e0!3m2!1sid!2sid!4v1692000000000!5m2!1sid!2sid" 
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="rounded-bottom"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Additional Contact Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="bg-light rounded p-4 text-center">
                <h5 class="text-primary mb-3">
                    <i class="fas fa-question-circle me-2"></i>Butuh Bantuan Lainnya?
                </h5>
                <p class="mb-3">Tim kami siap membantu Anda dengan pertanyaan seputar pendaftaran, kurikulum, atau informasi sekolah lainnya.</p>
                <div class="row justify-content-center">
                    <div class="col-md-4 mb-2">
                        <a href="tel:+629211123456" class="btn btn-outline-primary w-100">
                            <i class="fas fa-phone me-2"></i>Hubungi Langsung
                        </a>
                    </div>
                    <div class="col-md-4 mb-2">
                        <a href="mailto:info@sma1ternate.sch.id" class="btn btn-outline-success w-100">
                            <i class="fas fa-envelope me-2"></i>Kirim Email
                        </a>
                    </div>
                    <div class="col-md-4 mb-2">
                        <a href="<?= BASEURL; ?>/tentang" class="btn btn-outline-info w-100">
                            <i class="fas fa-info-circle me-2"></i>Info Sekolah
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    let isSubmitting = false;

    // Fungsi untuk mencegah submit ganda
    function preventDoubleSubmit(btn) {
        if (isSubmitting) return false;
        
        isSubmitting = true;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';
        
        // Reset setelah 10 detik sebagai fallback
        setTimeout(() => {
            isSubmitting = false;
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Kirim Pesan';
        }, 10000);
        
        return true;
    }

    // Enhanced client-side validation
    function validateForm() {
        const nama = document.getElementById('nama').value.trim();
        const email = document.getElementById('email').value.trim();
        const subjek = document.getElementById('subjek').value.trim();
        const pesan = document.getElementById('pesan').value.trim();
        
        // Sanitize input untuk mencegah XSS
        const sanitize = (str) => {
            const div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        };

        // Validasi nama
        if (nama.length < 2) {
            Swal.fire({
                icon: 'warning',
                title: 'Validasi Error',
                text: 'Nama minimal 2 karakter!',
                confirmButtonColor: '#0d6efd'
            });
            return false;
        }

        // Validasi email dengan regex yang lebih ketat
        const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!emailRegex.test(email)) {
            Swal.fire({
                icon: 'warning',
                title: 'Validasi Error',
                text: 'Format email tidak valid!',
                confirmButtonColor: '#0d6efd'
            });
            return false;
        }

        // Validasi subjek
        if (subjek.length < 3) {
            Swal.fire({
                icon: 'warning',
                title: 'Validasi Error',
                text: 'Subjek minimal 3 karakter!',
                confirmButtonColor: '#0d6efd'
            });
            return false;
        }

        // Validasi pesan
        if (pesan.length < 10) {
            Swal.fire({
                icon: 'warning',
                title: 'Validasi Error',
                text: 'Pesan minimal 10 karakter!',
                confirmButtonColor: '#0d6efd'
            });
            return false;
        }

        // Validasi panjang maksimal untuk mencegah spam
        if (nama.length > 100 || subjek.length > 200 || pesan.length > 2000) {
            Swal.fire({
                icon: 'warning',
                title: 'Validasi Error',
                text: 'Pesan terlalu panjang!',
                confirmButtonColor: '#0d6efd'
            });
            return false;
        }

        // Cek untuk konten spam sederhana
        const spamWords = ['spam', 'free money', 'click here', 'viagra', 'casino'];
        const content = (nama + ' ' + subjek + ' ' + pesan).toLowerCase();
        for (const word of spamWords) {
            if (content.includes(word)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Konten Tidak Diizinkan',
                    text: 'Pesan mengandung konten yang tidak diizinkan!',
                    confirmButtonColor: '#0d6efd'
                });
                return false;
            }
        }

        return true;
    }

    // Form submit handler dengan AJAX
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!validateForm() || !preventDoubleSubmit(submitBtn)) {
            return;
        }

        // Prepare form data dengan sanitasi
        const formData = new FormData();
        formData.append('nama', document.getElementById('nama').value.trim());
        formData.append('email', document.getElementById('email').value.trim());
        formData.append('subjek', document.getElementById('subjek').value.trim());
        formData.append('pesan', document.getElementById('pesan').value.trim());
        // formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
        
        // Add timestamp untuk mencegah replay attacks
        formData.append('timestamp', Date.now());

        // AJAX request dengan error handling
        fetch('<?= BASEURL; ?>/kontak/kirim', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            isSubmitting = false;
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Kirim Pesan';

            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Pesan Berhasil Dikirim!',
                    text: data.message,
                    confirmButtonColor: '#0d6efd',
                    timer: 5000,
                    showConfirmButton: true
                }).then(() => {
                    form.reset(); // Reset form setelah berhasil
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Mengirim Pesan',
                    text: data.message,
                    confirmButtonColor: '#0d6efd'
                });
            }
        })
        .catch(error => {
            isSubmitting = false;
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Kirim Pesan';
            
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: 'Gagal mengirim pesan. Silakan coba lagi atau hubungi kami langsung.',
                confirmButtonColor: '#0d6efd'
            });
        });
    });

    // Real-time validation feedback
    const inputs = form.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            this.classList.remove('is-invalid', 'is-valid');
            
            if (this.value.trim()) {
                // Validasi berdasarkan type
                let isValid = true;
                
                if (this.type === 'email') {
                    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                    isValid = emailRegex.test(this.value.trim());
                } else if (this.name === 'nama') {
                    isValid = this.value.trim().length >= 2;
                } else if (this.name === 'subjek') {
                    isValid = this.value.trim().length >= 3;
                } else if (this.name === 'pesan') {
                    isValid = this.value.trim().length >= 10;
                }
                
                this.classList.add(isValid ? 'is-valid' : 'is-invalid');
            }
        });
    });

    // Cegah paste konten berbahaya
    inputs.forEach(input => {
        input.addEventListener('paste', function(e) {
            setTimeout(() => {
                const value = this.value;
                // Remove script tags dan HTML tags lainnya
                const cleaned = value.replace(/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi, '')
                                   .replace(/<[^>]*>/g, '');
                if (value !== cleaned) {
                    this.value = cleaned;
                    Swal.fire({
                        icon: 'warning',
                        title: 'Konten Dibersihkan',
                        text: 'HTML tags telah dihapus dari input Anda.',
                        timer: 3000,
                        confirmButtonColor: '#0d6efd'
                    });
                }
            }, 100);
        });
    });
});
</script>