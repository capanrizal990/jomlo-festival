document.addEventListener('DOMContentLoaded', () => {
    // ===== 1. HAMBURGER MENU (MOBILE) =====
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('navMenu');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('active');
            hamburger.setAttribute('aria-expanded', String(isOpen));
        });

        // Tutup menu otomatis saat salah satu link diklik di HP
        navMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                hamburger.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // ===== 2. FILTER LINEUP =====
    const filterButtons = document.querySelectorAll('.filter-btn');
    const lineupCards = document.querySelectorAll('.lineup-card');

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            filterButtons.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');

            lineupCards.forEach((card) => {
                const sesi = card.getAttribute('data-sesi');
                if (filter === 'all' || sesi === filter) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        });
    });

    // ===== 3. ACCORDION FAQ =====
    const faqQuestions = document.querySelectorAll('.faq-question');

    faqQuestions.forEach((question) => {
        question.addEventListener('click', () => {
            const answer = question.nextElementSibling;
            const isExpanded = question.getAttribute('aria-expanded') === 'true';

            // Tutup FAQ lain yang sedang terbuka
            faqQuestions.forEach((other) => {
                if (other !== question) {
                    other.setAttribute('aria-expanded', 'false');
                    other.nextElementSibling.style.maxHeight = null;
                }
            });

            if (isExpanded) {
                question.setAttribute('aria-expanded', 'false');
                answer.style.maxHeight = null;
            } else {
                question.setAttribute('aria-expanded', 'true');
                answer.style.maxHeight = answer.scrollHeight + 'px';
            }
        });
    });

    // ===== 4. VALIDASI FORM & HITUNG TOTAL TIKET =====
    const ticketForm = document.getElementById('ticketForm');
    const namaInput = document.getElementById('nama');
    const emailInput = document.getElementById('email');
    const kategoriSelect = document.getElementById('kategori');
    const jumlahInput = document.getElementById('jumlah');
    const totalHargaEl = document.getElementById('totalHarga');
    const formSuccess = document.getElementById('formSuccess');

    const errorNama = document.getElementById('errorNama');
    const errorEmail = document.getElementById('errorEmail');
    const errorJumlah = document.getElementById('errorJumlah');

    const formatRupiah = (angka) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);
    };

    const hitungTotal = () => {
        const harga = Number(kategoriSelect.value) || 0;
        const jumlah = Math.max(1, Number(jumlahInput.value) || 1);
        totalHargaEl.textContent = formatRupiah(harga * jumlah);
    };

    if (ticketForm) {
        kategoriSelect.addEventListener('change', hitungTotal);
        jumlahInput.addEventListener('input', hitungTotal);
        hitungTotal();

        ticketForm.addEventListener('submit', (e) => {
            e.preventDefault();

            // Reset pesan error & sukses
            errorNama.textContent = '';
            errorEmail.textContent = '';
            errorJumlah.textContent = '';
            formSuccess.hidden = true;

            let isValid = true;
            const nama = namaInput.value.trim();
            const email = emailInput.value.trim();
            const jumlah = Number(jumlahInput.value);
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (nama.length < 3) {
                errorNama.textContent = 'Nama lengkap minimal 3 karakter.';
                isValid = false;
            }

            if (!emailPattern.test(email)) {
                errorEmail.textContent = 'Masukkan alamat email yang valid.';
                isValid = false;
            }

            if (isNaN(jumlah) || jumlah < 1 || jumlah > 5) {
                errorJumlah.textContent = 'Jumlah tiket harus antara 1 sampai 5.';
                isValid = false;
            }

            if (isValid) {
                const labelKategori = kategoriSelect.options[kategoriSelect.selectedIndex].text.split('—')[0].trim();
                const total = formatRupiah(Number(kategoriSelect.value) * jumlah);

                formSuccess.textContent = `Terima kasih, ${nama}! Simulasi pemesanan ${jumlah} tiket ${labelKategori} (total ${total}) berhasil. Bukti simulasi dikirim ke ${email}.`;
                formSuccess.hidden = false;

                ticketForm.reset();
                hitungTotal();
            }
        });
    }
});