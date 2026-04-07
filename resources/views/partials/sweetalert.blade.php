<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .swal2-popup {
        border-radius: 20px;
        border: 1px solid rgba(233, 213, 255, 0.9);
        box-shadow: 0 22px 48px rgba(123, 58, 237, 0.18) !important;
        font-family: 'Inter', sans-serif;
    }

    .swal2-title {
        color: #111827;
        font-weight: 800;
        letter-spacing: -0.01em;
    }

    .swal2-html-container,
    .swal2-content {
        color: #4B5563;
    }

    .swal2-confirm.btn-bookly-confirm,
    .swal2-confirm.btn-bookly-confirm:hover {
        border-radius: 12px !important;
        background: linear-gradient(135deg, #7B3AED, #6D28D9) !important;
        box-shadow: 0 10px 20px rgba(123, 58, 237, 0.22);
    }

    .swal2-cancel.btn-bookly-cancel,
    .swal2-cancel.btn-bookly-cancel:hover {
        border-radius: 12px !important;
        background: #EEF2FF !important;
        color: #4F46E5 !important;
        border: 1px solid #C7D2FE !important;
    }

    .swal2-icon.swal2-success [class^='swal2-success-line'] {
        background-color: #10B981 !important;
    }

    .swal2-icon.swal2-success .swal2-success-ring {
        border-color: rgba(16, 185, 129, 0.35) !important;
    }

    .swal2-icon.swal2-error {
        border-color: rgba(239, 68, 68, 0.35) !important;
        color: #EF4444 !important;
    }

    .swal2-icon.swal2-warning {
        border-color: rgba(245, 158, 11, 0.45) !important;
        color: #D97706 !important;
    }

    .swal2-show {
        animation: swal-pop-in 0.24s ease-out;
    }

    @keyframes swal-pop-in {
        0% {
            transform: scale(0.9);
            opacity: 0;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>

<script>
    (function () {
        if (typeof Swal === 'undefined') {
            return;
        }

        const BrandSwal = Swal.mixin({
            confirmButtonColor: '#7B3AED',
            cancelButtonColor: '#EEF2FF',
            backdrop: 'rgba(17, 24, 39, 0.38)',
            customClass: {
                popup: 'bookly-swal-popup',
                confirmButton: 'btn-bookly-confirm',
                cancelButton: 'btn-bookly-cancel'
            },
            buttonsStyling: true,
            showClass: {
                popup: 'swal2-show'
            }
        });

        const BrandToast = Swal.mixin({
            toast: true,
            position: 'top-end',
            timer: 2600,
            timerProgressBar: true,
            showConfirmButton: false,
            customClass: {
                popup: 'bookly-swal-popup'
            }
        });

        window.BrandSwal = BrandSwal;
        window.BooklyToast = BrandToast;

        @if (session('success'))
            BrandSwal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success'))
            });
        @endif

        @if (session('error'))
            BrandSwal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: @json(session('error'))
            });
        @endif

        @if (session('warning'))
            BrandSwal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: @json(session('warning'))
            });
        @endif

        @if ($errors->any())
            BrandSwal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                html: @json(implode('<br>', $errors->all()))
            });
        @endif

        document.querySelectorAll('[data-swal-confirm]').forEach(function (el) {
            el.addEventListener('click', function (event) {
                event.preventDefault();

                const title = el.getAttribute('data-swal-title') || 'Apakah Anda yakin?';
                const text = el.getAttribute('data-swal-text') || 'Tindakan ini tidak dapat dibatalkan.';
                const confirmText = el.getAttribute('data-swal-confirm-text') || 'Ya, lanjutkan';
                const cancelText = el.getAttribute('data-swal-cancel-text') || 'Batal';

                BrandSwal.fire({
                    title: title,
                    text: text,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: confirmText,
                    cancelButtonText: cancelText
                }).then(function (result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    if (el.tagName === 'A' && el.getAttribute('href')) {
                        window.location.href = el.getAttribute('href');
                        return;
                    }

                    const form = el.closest('form');
                    if (form) {
                        form.submit();
                    }
                });
            });
        });
    })();
</script>