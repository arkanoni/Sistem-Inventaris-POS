import $ from 'jquery';

// Jadikan jQuery tersedia secara global untuk skrip di halaman Blade
window.$ = window.jQuery = $;

$(function () {
    // Konfirmasi sebelum submit form yang punya atribut data-confirm (mis. tombol Hapus)
    $(document).on('submit', 'form[data-confirm]', function (event) {
        if (!window.confirm($(this).data('confirm'))) {
            event.preventDefault();
        }
    });
});
