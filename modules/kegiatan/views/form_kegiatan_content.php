<!-- Kartu form utama -->
<div class="glass-card p-8 md:p-12 animate-in fade-in slide-in-from-bottom-10 duration-1000 delay-200 shadow-2xl">
    <?php
    // Tampilkan pesan flash jika ada (misalnya validasi gagal)
    $alert_message = flashdata();
    if ($alert_message) {
        // Pesan peringatan / error validasi
        echo '<div class="bg-amber-50 border-l-4 border-amber-400 p-6 rounded-2xl mb-8 flex items-start space-x-4">
                <div class="flex-shrink-0">
                    <i class="bi bi-exclamation-triangle-fill text-amber-500 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-amber-800 uppercase tracking-wider mb-1">Perhatian</h3>
                    <div class="text-sm text-amber-700 font-medium">'.strip_tags($alert_message).'</div>
                </div>
              </div>';
    } else {
        // Panduan pengisian default
        echo '<div class="bg-brand-50 border border-brand-100 p-6 rounded-2xl mb-8 flex items-start space-x-4">
                <div class="flex-shrink-0">
                    <i class="bi bi-info-circle-fill text-brand-500 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-brand-800 uppercase tracking-wider mb-1">Panduan Pengisian</h3>
                    <div class="text-sm text-brand-700 font-medium leading-relaxed">
                       Isi form berikut untuk mengajukan permohonan kegiatan organisasi mahasiswa di lingkungan fakultas.
                       Pastikan semua informasi yang diberikan akurat dan lengkap. Harap lengkapi semua field yang bertanda bintang (*). 
                       Unggah dokumen proposal dalam format PDF, maksimal 10MB.
                    </div>
                </div>
              </div>';
    }
    ?>
    <!--
        Form pengajuan kegiatan.
        Action menuju ke method `kirim` pada controller Kegiatan.
        enctype multipart/form-data diperlukan karena ada upload file proposal.
    -->
    <form action="<?= BASE_URL ?>kegiatan/kirim" method="post" enctype="multipart/form-data" class="space-y-8">
        <?php
        // CSRF token untuk keamanan form submission
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        echo form_hidden('csrf_token', $_SESSION['csrf_token']);
        ?>
        <!-- ============================================================
             Data Kegiatan
             Kolom: nama_kegiatan, deskripsi_kegiatan, organisasi
        ============================================================ -->
        <div>
            <h3 class="text-lg font-bold text-slate-700 mb-6 pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="bi bi-calendar-event-fill text-brand-500"></i>
                Data Kegiatan
            </h3>
            <div class="space-y-6">
                <!-- Nama Kegiatan → kolom: nama_kegiatan -->
                <div>
                    <label for="nama_kegiatan" class="label-modern">Nama Kegiatan *</label>
                    <input
                        type="text"
                        class="input-sleek h-14"
                        name="nama_kegiatan"
                        id="nama_kegiatan"
                        placeholder="Contoh: Seminar Nasional Budaya Indonesia"
                        required
                    >
                    <p class="mt-2 text-xs text-slate-400 font-medium ml-1">
                        Tuliskan nama lengkap kegiatan yang akan diselenggarakan.
                    </p>
                </div>
                <!-- Deskripsi Kegiatan → kolom: deskripsi_kegiatan -->
                <div>
                    <label for="deskripsi_kegiatan" class="label-modern">Deskripsi Singkat Kegiatan *</label>
                    <textarea 
                        class="input-sleek"
                        name="deskripsi_kegiatan"
                        id="deskripsi_kegiatan"
                        required
                    ></textarea>
                    <p class="mt-2 text-xs text-slate-400 font-medium ml-1">
                        Tuliskan deskripsi singkat kegiatan yang akan diselenggarakan.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Organisasi → kolom: organisasi -->
                    <div>
                        <label for="organisasi" class="label-modern">Nama Organisasi Mahasiswa *</label>
                        <input
                            type="text"
                            class="input-sleek h-14"
                            name="organisasi"
                            id="organisasi"
                            placeholder="Contoh: BEM Fakultas Ilmu Budaya"
                            required
                        >
                        <p class="mt-2 text-xs text-slate-400 font-medium ml-1">
                            Nama resmi unit kegiatan mahasiswa penyelenggara.
                        </p>
                    </div>
                    <!-- Nama Ketua Pelaksana → kolom: nama_ketua_pelaksana -->
                    <div>
                        <label for="nama_ketua_pelaksana" class="label-modern">Nama Ketua Pelaksana / PO *</label>
                        <input
                            type="text"
                            class="input-sleek h-14"
                            name="nama_ketua_pelaksana"
                            id="nama_ketua_pelaksana"
                            placeholder="Contoh: Budi Santoso"
                            required
                        >
                        <p class="mt-2 text-xs text-slate-400 font-medium ml-1">
                            Nama project officer yang bertanggung jawab atas kegiatan ini.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================
             Tempat dan Fasilitas
             Kolom: lokasi, fasilitas_dipinjam
        ============================================================ -->
        <div>
            <h3 class="text-lg font-bold text-slate-700 mb-6 pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="bi bi-geo-alt-fill text-brand-500"></i>
                Tempat dan Fasilitas
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Lokasi Kegiatan → kolom: lokasi -->
                <div>
                    <label for="lokasi" class="label-modern">Lokasi Kegiatan *</label>
                    <input
                        type="text"
                        class="input-sleek h-14"
                        name="lokasi"
                        id="lokasi"
                        placeholder="Contoh: Gedung IX Lantai 3, FIB UI"
                        required
                    >
                    <p class="mt-2 text-xs text-slate-400 font-medium ml-1">
                        Sebutkan gedung, ruang, atau area tempat kegiatan berlangsung.
                    </p>
                </div>
                <!-- Fasilitas yang Dipinjam → kolom: fasilitas_dipinjam (opsional) -->
                <div>
                    <label for="fasilitas_dipinjam" class="label-modern">Permohonan Peminjaman Fasilitas</label>
                    <input
                        type="text"
                        class="input-sleek h-14"
                        name="fasilitas_dipinjam"
                        id="fasilitas_dipinjam"
                        placeholder="Contoh: Auditorium, Ruang Kelas G.1.01"
                    >
                    <p class="mt-2 text-xs text-slate-400 font-medium ml-1">
                        Isi jika memerlukan peminjaman ruang kelas, auditorium, atau fasilitas lainnya. Kosongkan jika tidak ada.
                    </p>
                </div>
            </div>
        </div>
        <!-- ============================================================
             Jadwal Kegiatan
             Kolom: tanggal_mulai, tanggal_selesai, waktu_mulai, waktu_selesai
        ============================================================ -->
        <div>
            <h3 class="text-lg font-bold text-slate-700 mb-6 pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="bi bi-clock-fill text-brand-500"></i>
                Jadwal Kegiatan
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Tanggal Mulai → kolom: tanggal_mulai -->
                <div>
                    <label for="tanggal_mulai" class="label-modern">Tanggal Mulai *</label>
                    <input
                        type="date"
                        class="input-sleek h-14"
                        name="tanggal_mulai"
                        id="tanggal_mulai"
                        required
                    >
                </div>
                <!-- Tanggal Selesai → kolom: tanggal_selesai -->
                <div>
                    <label for="tanggal_selesai" class="label-modern">Tanggal Selesai *</label>
                    <input
                        type="date"
                        class="input-sleek h-14"
                        name="tanggal_selesai"
                        id="tanggal_selesai"
                        required
                    >
                </div>
                <!-- Waktu Mulai → kolom: waktu_mulai -->
                <div>
                    <label for="waktu_mulai" class="label-modern">Jam Mulai *</label>
                    <input
                        type="time"
                        class="input-sleek h-14"
                        name="waktu_mulai"
                        id="waktu_mulai"
                        required
                    >
                </div>
                <!-- Waktu Selesai → kolom: waktu_selesai -->
                <div>
                    <label for="waktu_selesai" class="label-modern">Jam Selesai *</label>
                    <input
                        type="time"
                        class="input-sleek h-14"
                        name="waktu_selesai"
                        id="waktu_selesai"
                        required
                    >
                </div>
            </div>
        </div>
        <!-- ============================================================
             Dokumen Proposal
             Kolom: dokumen_proposal
        ============================================================ -->
        <div>
            <h3 class="text-lg font-bold text-slate-700 mb-6 pb-3 border-b border-slate-100 flex items-center gap-2">
                <i class="bi bi-file-earmark-text-fill text-brand-500"></i>
                Dokumen Proposal
            </h3>
            <!-- Upload Dokumen Proposal → kolom: dokumen_proposal -->
            <div>
                <label for="dokumen_proposal" class="label-modern">Unggah Berkas Proposal *</label>
                <div class="relative group">
                    <!-- Input file tersembunyi di balik area drop zone -->
                    <input
                        type="file"
                        class="opacity-0 absolute inset-0 cursor-pointer z-10 w-full h-full"
                        name="dokumen_proposal"
                        id="dokumen_proposal"
                        accept=".pdf,.doc,.docx"
                    >
                    <!-- Area drop zone visual -->
                    <div class="border-2 border-dashed border-gray-300 rounded-3xl p-10 group-hover:border-brand-400 transition-all duration-300 flex flex-col items-center justify-center bg-gray-50/50 group-hover:bg-brand-50/30">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center shadow-sm mb-4 group-hover:shadow-md transition-all duration-300">
                            <i class="bi bi-file-earmark-arrow-up-fill text-2xl text-brand-500"></i>
                        </div>
                        <p class="text-slate-600 font-bold mb-1">Klik atau seret berkas ke area ini</p>
                        <p class="text-slate-400 text-sm font-medium">Format: PDF, DOC, DOCX &mdash; Maksimal 10MB</p>
                    </div>
                </div>
                <!-- Feedback nama file yang dipilih (ditampilkan via JavaScript) -->
                <div id="feedback-dokumen" class="mt-3 text-sm text-brand-700 font-bold hidden items-center">
                    <i class="bi bi-check-circle-fill mr-2"></i>
                    Berkas dipilih: <span id="nama-dokumen" class="ml-1 font-medium text-slate-600"></span>
                </div>
                <p class="mt-2 text-xs text-slate-400 font-medium ml-1">
                    Unggah dokumen proposal kegiatan yang telah ditandatangani oleh ketua organisasi.
                </p>
            </div>
        </div>
        <!-- ============================================================
             Tombol Submit
        ============================================================ -->
        <div class="pt-6">
            <button type="submit" class="btn-modern w-full text-lg md:text-xl py-5" id="tombol_kirim_kegiatan">
                <i class="bi bi-send-fill mr-3"></i> Kirim Pengajuan Kegiatan
            </button>
            <p class="text-center mt-6 text-slate-400 text-sm font-medium">
                <i class="bi bi-shield-lock-fill mr-1.5 opacity-60"></i>
                Pengajuan Anda akan diproses oleh Manajer Kemahasiswaan dan Manajer Umum Fakultas.
            </p>
        </div>
    </form>
</div>