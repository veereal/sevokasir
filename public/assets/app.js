(() => {
    'use strict';

    const navToggle = document.querySelector('[data-nav-toggle]');
    const navMenu = document.querySelector('[data-nav-menu]');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    document.querySelectorAll('[data-dismiss]').forEach((button) => {
        button.addEventListener('click', () => button.closest('.flash')?.remove());
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?';
            if (!window.confirm(message)) event.preventDefault();
        });
    });

    const sidebarToggle = document.querySelector('[data-admin-toggle]');
    const adminSidebar = document.querySelector('[data-admin-sidebar]');
    if (sidebarToggle && adminSidebar) {
        sidebarToggle.addEventListener('click', () => adminSidebar.classList.toggle('open'));
        document.addEventListener('click', (event) => {
            if (window.innerWidth <= 760 && adminSidebar.classList.contains('open')
                && !adminSidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                adminSidebar.classList.remove('open');
            }
        });
    }

    const availabilityDate = document.querySelector('[data-availability-date]');
    const availabilityStart = document.querySelector('[data-availability-start]');
    const availabilityEnd = document.querySelector('[data-availability-end]');
    const availabilityResult = document.querySelector('[data-availability-result]');
    if (availabilityDate && availabilityResult && availabilityStart && availabilityEnd) {
        const endpoint = availabilityResult.dataset.url;
        const renderMessage = (message, className = 'availability-loading') => {
            availabilityResult.replaceChildren();
            const element = document.createElement('div');
            element.className = className;
            element.textContent = message;
            availabilityResult.append(element);
        };

        const appendText = (parent, tag, className, content) => {
            const element = document.createElement(tag);
            if (className) element.className = className;
            element.textContent = content;
            parent.append(element);
            return element;
        };

        const loadAvailability = async () => {
            if (!availabilityDate.value || !availabilityStart.value || !availabilityEnd.value) {
                renderMessage('Lengkapi tanggal dan rentang waktu untuk memuat snapshot.');
                return;
            }
            if (availabilityEnd.value <= availabilityStart.value) {
                renderMessage('Jam selesai harus setelah jam mulai.', 'flash-error');
                return;
            }

            renderMessage('Memeriksa snapshot jadwal...');
            try {
                const url = new URL(endpoint, window.location.origin);
                url.searchParams.set('date', availabilityDate.value);
                url.searchParams.set('start', availabilityStart.value);
                url.searchParams.set('end', availabilityEnd.value);
                const response = await fetch(url, {
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                });
                if (!response.ok) throw new Error('Jadwal tidak dapat dimuat. Periksa koneksi dan coba lagi.');
                const payload = await response.json();
                availabilityResult.replaceChildren();

                const source = document.createElement('div');
                source.className = `availability-source-result ${payload.source_status || 'unknown'}`;
                const statusText = payload.source_status_label || 'Belum ada data jadwal';
                appendText(source, 'strong', '', statusText);
                appendText(source, 'small', '', payload.source_fetched_at
                    ? `Diambil ${payload.source_fetched_at}`
                    : 'Tambahkan data jadwal untuk tanggal dan rentang waktu ini terlebih dahulu.');
                if (payload.source_note) appendText(source, 'p', '', payload.source_note);
                availabilityResult.append(source);

                if (Array.isArray(payload.busy) && payload.busy.length > 0) {
                    appendText(availabilityResult, 'div', 'availability-local-heading', 'Pengajuan yang tercatat di SEVokasi:');
                    payload.busy.forEach((slot) => {
                        const row = document.createElement('div');
                        row.className = 'availability-slot';
                        const time = document.createElement('span');
                        time.textContent = `${slot.start} – ${slot.end}`;
                        const status = document.createElement('span');
                        status.textContent = slot.status === 'approved' ? 'Disetujui' : 'Menunggu';
                        row.append(time, status);
                        availabilityResult.append(row);
                    });
                } else {
                    appendText(availabilityResult, 'small', 'availability-local-empty', 'Belum ada pengajuan lokal pada tanggal ini.');
                }
                appendText(availabilityResult, 'small', 'disclaimer', payload.note || 'Snapshot bukan status real-time.');
            } catch (error) {
                renderMessage(error.message || 'Terjadi kesalahan saat memuat jadwal. Coba lagi.', 'flash-error');
            }
        };

        [availabilityDate, availabilityStart, availabilityEnd].forEach((input) => {
            input.addEventListener('change', loadAvailability);
        });
        loadAvailability();
    }

    document.querySelectorAll('.upload-field input[type="file"]').forEach((input) => {
        input.addEventListener('change', () => {
            const label = input.closest('.upload-field');
            if (!label) return;
            const small = label.querySelector('small');
            if (small && input.files && input.files[0]) {
                small.textContent = input.files[0].name;
            }
        });
    });
})();
