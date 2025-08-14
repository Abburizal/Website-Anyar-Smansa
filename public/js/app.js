/**
 * Website Sekolah JavaScript - Enhanced with jQuery
 * Fitur: AJAX form submission, smooth scrolling, interactive elements
 */

$(document).ready(function() {
    
    // ============================================
    // 0. PAGE ENTRANCE ANIMATIONS
    // ============================================
    // Add entrance animations to elements
    $('.container').addClass('animate__animated animate__fadeInUp');
    $('.card').each(function(index) {
        $(this).addClass('animate__animated animate__fadeInUp').css('animation-delay', (index * 0.2) + 's');
    });
    
    // Enhanced form styling
    $('#contactForm input, #contactForm textarea').on('focus', function() {
        $(this).parent().addClass('focused');
    }).on('blur', function() {
        if (!$(this).val()) {
            $(this).parent().removeClass('focused');
        }
    });
    
    // ============================================
    // 1. AJAX FORM SUBMISSION UNTUK KONTAK
    // ============================================
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        
        // Disable submit button untuk mencegah double submit
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Mengirim...');
        
        // Ambil data form
        const formData = $(this).serialize();
        
        // AJAX request
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Show success message
                    showAlert('success', response.message);
                    // Reset form
                    $('#contactForm')[0].reset();
                } else {
                    showAlert('danger', response.message);
                }
            },
            error: function() {
                showAlert('danger', 'Terjadi kesalahan. Silakan coba lagi.');
            },
            complete: function() {
                // Re-enable submit button
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });
    
    // ============================================
    // 2. ENHANCED ALERT SYSTEM WITH SWEETALERT2
    // ============================================
    function showAlert(type, message) {
        // Use SweetAlert2 for beautiful alerts
        const icon = type === 'success' ? 'success' : 'error';
        const title = type === 'success' ? 'Berhasil!' : 'Oops...';
        
        Swal.fire({
            icon: icon,
            title: title,
            text: message,
            timer: type === 'success' ? 3000 : 5000,
            timerProgressBar: true,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        });
    }
    
    // ============================================
    // 3. SMOOTH SCROLLING
    // ============================================
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        const target = $(this.getAttribute('href'));
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 100
            }, 1000);
        }
    });
    
    // ============================================
    // 4. NAVBAR SCROLL EFFECT
    // ============================================
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('.navbar').addClass('navbar-scrolled');
        } else {
            $('.navbar').removeClass('navbar-scrolled');
        }
    });
    
    // ============================================
    // 5. FORM VALIDATION ENHANCEMENT
    // ============================================
    $('input, textarea').on('blur', function() {
        validateField($(this));
    });
    
    function validateField(field) {
        const value = field.val().trim();
        const fieldType = field.attr('type');
        let isValid = true;
        let message = '';
        
        // Required field validation
        if (field.prop('required') && value === '') {
            isValid = false;
            message = 'Field ini wajib diisi';
        }
        
        // Email validation
        if (fieldType === 'email' && value !== '') {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                message = 'Format email tidak valid';
            }
        }
        
        // Show/hide validation feedback
        field.removeClass('is-valid is-invalid');
        field.next('.invalid-feedback').remove();
        
        if (!isValid) {
            field.addClass('is-invalid');
            field.after(`<div class="invalid-feedback">${message}</div>`);
        } else if (value !== '') {
            field.addClass('is-valid');
        }
    }
    
    // ============================================
    // 6. LOADING OVERLAY FOR NAVIGATION
    // ============================================
    $('.nav-link, .navbar-brand').on('click', function() {
        const href = $(this).attr('href');
        if (href && href !== '#' && !href.startsWith('#')) {
            showLoadingOverlay();
        }
    });
    
    function showLoadingOverlay() {
        const overlay = `
            <div id="loadingOverlay" class="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center" style="background: rgba(0,0,0,0.5); z-index: 9999;">
                <div class="text-center text-white">
                    <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div>Memuat halaman...</div>
                </div>
            </div>
        `;
        
        if ($('#loadingOverlay').length === 0) {
            $('body').append(overlay);
        }
    }
    
    // ============================================
    // 7. CARD HOVER EFFECTS
    // ============================================
    $('.card').hover(
        function() {
            $(this).addClass('shadow-lg').css('transform', 'translateY(-5px)');
        },
        function() {
            $(this).removeClass('shadow-lg').css('transform', 'translateY(0)');
        }
    );
    
    // ============================================
    // 8. AUTO-HIDE FLASH MESSAGES
    // ============================================
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 4000);
    
    console.log('🚀 Website Sekolah JavaScript loaded successfully!');
});

// ============================================
// CSS ENHANCEMENTS VIA JAVASCRIPT
// ============================================
$(document).ready(function() {
    // Add custom CSS for enhanced effects
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            .navbar-scrolled {
                box-shadow: 0 2px 4px rgba(0,0,0,.1);
                transition: all 0.3s ease;
            }
            .card {
                transition: all 0.3s ease;
                border: none !important;
            }
            .card:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(0,0,0,.15) !important;
            }
            .btn {
                transition: all 0.2s ease;
                border-radius: 8px;
            }
            .btn:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(0,0,0,.15);
            }
            .nav-link:hover {
                transform: translateY(-2px);
                transition: all 0.2s ease;
            }
            .form-control {
                border-radius: 8px;
                border: 2px solid #e9ecef;
                transition: all 0.3s ease;
            }
            .form-control:focus {
                border-color: #007bff;
                box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
                transform: translateY(-1px);
            }
            .focused .form-label {
                color: #007bff;
                transform: translateY(-2px);
                transition: all 0.3s ease;
            }
            .bg-primary {
                background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
            }
            .bg-success {
                background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
            }
            .bg-info {
                background: linear-gradient(135deg, #17a2b8 0%, #117a8b 100%) !important;
            }
            .bg-danger {
                background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%) !important;
            }
            .bg-warning {
                background: linear-gradient(135deg, #ffc107 0%, #d39e00 100%) !important;
            }
            .display-4 {
                font-weight: 700;
                text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            }
            .rounded-circle {
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }
            @media (max-width: 768px) {
                .display-4 {
                    font-size: 2rem;
                }
                .card-body {
                    padding: 1.5rem !important;
                }
            }
        `)
        .appendTo('head');
});
