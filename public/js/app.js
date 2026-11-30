// My Finance - interaksi antarmuka (tanpa dependensi)
document.addEventListener('DOMContentLoaded', function () {
    // Menu sidebar pada layar kecil
    var menuBtn = document.getElementById('menuBtn');
    var overlay = document.getElementById('overlay');
    if (menuBtn) {
        menuBtn.addEventListener('click', function () {
            document.body.classList.toggle('nav-open');
        });
    }
    if (overlay) {
        overlay.addEventListener('click', function () {
            document.body.classList.remove('nav-open');
        });
    }

    // Konfirmasi sebelum menghapus: <form data-confirm="Pesan">
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });

    // Filter pilihan kategori berdasarkan jenis transaksi pada form transaksi
    var typeInputs = document.querySelectorAll('input[name="type"][data-filter-categories]');
    var categorySelect = document.getElementById('category_id');
    if (typeInputs.length && categorySelect) {
        var applyFilter = function () {
            var checked = document.querySelector('input[name="type"][data-filter-categories]:checked');
            var type = checked ? checked.value : null;
            Array.prototype.forEach.call(categorySelect.options, function (option) {
                if (!option.value) { return; }
                var match = !type || option.getAttribute('data-type') === type;
                option.hidden = !match;
                option.disabled = !match;
            });
            var selected = categorySelect.options[categorySelect.selectedIndex];
            if (selected && selected.value && selected.disabled) {
                categorySelect.value = '';
            }
        };
        typeInputs.forEach(function (input) { input.addEventListener('change', applyFilter); });
        applyFilter();
    }
});
