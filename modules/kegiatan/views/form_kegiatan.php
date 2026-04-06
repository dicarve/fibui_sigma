<?php
/**
 * View: Form Pengajuan Kegiatan Mahasiswa
 *
 * Menampilkan form untuk mengajukan permohonan kegiatan mahasiswa.
 * Field-field pada form ini disesuaikan dengan kolom pada tabel `kegiatan`.
 *
 * Kolom yang diisi oleh form ini:
 * - nama_kegiatan       : Nama / judul kegiatan
 * - nama_organisasi     : Nama organisasi mahasiswa penyelenggara
 * - nama_ketua_pelaksana: Nama ketua pelaksana / project officer
 * - lokasi              : Lokasi / tempat penyelenggaraan kegiatan
 * - fasilitas_dipinjam  : Fasilitas fakultas yang dimohon (opsional)
 * - tanggal_mulai       : Tanggal mulai pelaksanaan
 * - tanggal_selesai     : Tanggal selesai pelaksanaan
 * - waktu_mulai         : Jam mulai pelaksanaan
 * - waktu_selesai       : Jam selesai pelaksanaan
 * - dokumen_proposal    : File dokumen proposal kegiatan (upload)
 */
require __DIR__ . '/header.php';
require __DIR__ . '/nav.php';
?>

<main class="max-w-4xl mx-auto px-4 py-12 md:py-20 relative overflow-hidden">

    <!-- Dekorasi latar belakang -->
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-brand-200/30 rounded-full blur-3xl -z-10"></div>
    <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-brand-100/40 rounded-full blur-3xl -z-10"></div>

    <!-- Judul halaman -->
    <div class="text-center mb-12 animate-in fade-in slide-in-from-bottom-5 duration-700">
        <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight text-slate-900 mb-4 bg-clip-text text-transparent bg-gradient-to-r from-brand-700 to-brand-500 pb-2">
            Form Pengajuan Kegiatan
        </h2>
    </div>

    <?php require __DIR__ . '/form_kegiatan_content.php'; ?>
</main>

<script>
    /**
     * Menampilkan nama berkas yang dipilih pada area upload dokumen proposal.
     * Dipanggil saat pengguna memilih file melalui input file.
     */
    document.getElementById('dokumen_proposal').addEventListener('change', function () {
        const selected_file = this.files[0];
        const feedback_container = document.getElementById('feedback-dokumen');
        const file_name_span = document.getElementById('nama-dokumen');

        if (selected_file) {
            // Tampilkan nama file yang dipilih
            feedback_container.classList.remove('hidden');
            feedback_container.classList.add('flex');
            file_name_span.textContent = selected_file.name;
        } else {
            // Sembunyikan feedback jika tidak ada file dipilih
            feedback_container.classList.add('hidden');
            feedback_container.classList.remove('flex');
        }
    });

    /**
     * Validasi sisi klien: tanggal_selesai tidak boleh sebelum tanggal_mulai.
     * Dijalankan saat nilai tanggal_selesai berubah.
     */
    document.getElementById('tanggal_selesai').addEventListener('change', function () {
        const tanggal_mulai  = document.getElementById('tanggal_mulai').value;
        const tanggal_selesai = this.value;

        if (tanggal_mulai && tanggal_selesai && tanggal_selesai < tanggal_mulai) {
            alert('Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
            this.value = '';
        }
    });

    /**
     * Validasi sisi klien: waktu_selesai tidak boleh sebelum waktu_mulai
     * jika kegiatan berlangsung pada tanggal yang sama.
     */
    document.getElementById('waktu_selesai').addEventListener('change', function () {
        const tanggal_mulai   = document.getElementById('tanggal_mulai').value;
        const tanggal_selesai = document.getElementById('tanggal_selesai').value;
        const waktu_mulai     = document.getElementById('waktu_mulai').value;
        const waktu_selesai   = this.value;

        // Cek hanya jika kegiatan berlangsung satu hari (tanggal sama)
        if (tanggal_mulai && tanggal_selesai && tanggal_mulai === tanggal_selesai) {
            if (waktu_mulai && waktu_selesai && waktu_selesai <= waktu_mulai) {
                alert('Jam selesai harus lebih akhir dari jam mulai.');
                this.value = '';
            }
        }
    });

    /**
     * Efek visual navbar saat halaman di-scroll.
     * Memberikan efek mengecil dan blur lebih kuat saat scroll ke bawah.
     */
    window.addEventListener('scroll', function () {
        const navigasi = document.getElementById('navigasi-utama');
        if (!navigasi) return;

        const glass_card = navigasi.querySelector('.glass-card');
        if (!glass_card) return;

        if (window.scrollY > 20) {
            glass_card.style.transform = 'translateY(-5px) scale(0.99)';
            glass_card.style.background = 'rgba(255, 255, 255, 0.9)';
        } else {
            glass_card.style.transform = 'translateY(0) scale(1)';
            glass_card.style.background = 'rgba(255, 255, 255, 0.7)';
        }
    });
</script>

<?php require __DIR__ . '/footer.php'; ?>