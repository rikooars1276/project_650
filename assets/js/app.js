// Form dengan atribut data-konfirmasi meminta persetujuan sebelum dikirim
document.querySelectorAll('form[data-konfirmasi]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!confirm(form.dataset.konfirmasi)) {
            event.preventDefault();
        }
    });
});
