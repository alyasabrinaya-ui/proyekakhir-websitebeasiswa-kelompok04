document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-flash]').forEach(function (flash) {
        setTimeout(function () { flash.style.display = 'none'; }, 4200);
    });

    const menuButton = document.querySelector('[data-menu-button]');
    const menu = document.querySelector('[data-menu]');
    if (menuButton && menu) {
        menuButton.addEventListener('click', function () {
            menu.classList.toggle('hidden');
        });
    }

    const searchInput = document.querySelector('[data-search]');
    const cards = Array.from(document.querySelectorAll('[data-card]'));
    const emptySearch = document.querySelector('[data-empty-search]');
    if (searchInput && cards.length > 0) {
        searchInput.addEventListener('input', function () {
            const keyword = searchInput.value.toLowerCase().trim();
            let visible = 0;
            cards.forEach(function (card) {
                const text = (card.getAttribute('data-keyword') || '').toLowerCase();
                const match = text.includes(keyword);
                card.classList.toggle('hidden', !match);
                if (match) visible += 1;
            });
            if (emptySearch) emptySearch.classList.toggle('hidden', visible !== 0);
        });
    }

    const registerForm = document.querySelector('[data-register-form]');
    if (registerForm) {
        registerForm.addEventListener('submit', function (event) {
            const nilai = parseFloat((registerForm.querySelector('[name="nilai_rata"]') || {}).value || '-1');
            if (Number.isNaN(nilai) || nilai < 0 || nilai > 100) {
                event.preventDefault(); alert('Nilai/IPK harus di antara 0 sampai 100.'); return;
            }
            const fileInputs = Array.from(registerForm.querySelectorAll('input[type="file"]'));
            for (const input of fileInputs) {
                const files = Array.from(input.files || []);
                for (const file of files) {
                    if (file.size > 5 * 1024 * 1024) {
                        event.preventDefault(); alert('Ukuran tiap berkas maksimal 5 MB.'); return;
                    }
                }
            }
        });
    }

    document.querySelectorAll('[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const message = form.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?';
            if (!confirm(message)) event.preventDefault();
        });
    });

    document.querySelectorAll('[data-copy]').forEach(function (button) {
        button.addEventListener('click', function () {
            const selector = button.getAttribute('data-copy');
            const target = selector ? document.querySelector(selector) : null;
            if (!target) return;
            const text = target.textContent.trim();
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(function () {
                    const old = button.textContent;
                    button.textContent = 'Kode Disalin';
                    setTimeout(function () { button.textContent = old; }, 1600);
                });
            } else {
                alert(text);
            }
        });
    });

    document.querySelectorAll('[data-category-picker]').forEach(function (button) {
        button.addEventListener('click', function () {
            const href = button.getAttribute('data-href');
            if (href) window.location.href = href;
        });
    });
});
