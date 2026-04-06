<!-- Header Page -->
<div class="flex items-end justify-between mb-8">
    <div>
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 mb-1">Daftar Kegiatan</h2>
    </div>
    
    <div class="hidden lg:flex items-center space-x-3 bg-white p-2 rounded-2xl border border-slate-200/60 shadow-sm">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-3 mr-2">Tampilan:</p>
        <?php
        $dropdown_attr['onchange'] = 'setPerPage()';
        $dropdown_attr['class'] = 'border-none text-xs font-bold text-slate-600 bg-slate-50 rounded-xl px-4 py-2 cursor-pointer focus:ring-0';
        echo form_dropdown('per_page', $per_page_options, $selected_per_page, $dropdown_attr); 
        ?>
    </div>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm p-8 mb-8 animate-in fade-in slide-in-from-bottom-5 duration-700 delay-200">
    <div class="flex items-center mb-6">
        <div class="w-8 h-8 bg-brand-50 rounded-lg flex items-center justify-center mr-3">
            <i class="bi bi-funnel-fill text-brand-600"></i>
        </div>
        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Filter Data Kegiatan</h3>
    </div>
    
    <form action="<?= BASE_URL ?>kegiatan/manage" method="get" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 items-end">
        <!-- Filter: Nomor Kegiatan → kolom no_kegiatan (exact match) -->
        <div>
            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 block ml-1">No. Kegiatan</label>
            <input type="text" name="no_kegiatan" value="<?= $search_criteria['no_kegiatan'] ?? '' ?>" placeholder="Cari No..." class="w-full border-none bg-slate-50 rounded-xl text-xs font-bold text-slate-600 focus:ring-2 focus:ring-brand-500/20 px-4 py-3 transition-all">
        </div>

        <!-- Filter: Nama Kegiatan → kolom nama_kegiatan (LIKE search) -->
        <div>
            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 block ml-1">Nama Kegiatan</label>
            <input type="text" name="nama_kegiatan" value="<?= $search_criteria['nama_kegiatan'] ?? '' ?>" placeholder="Cari nama kegiatan..." class="w-full border-none bg-slate-50 rounded-xl text-xs font-bold text-slate-600 focus:ring-2 focus:ring-brand-500/20 px-4 py-3 transition-all">
        </div>

        <!-- Filter: Organisasi → kolom organisasi (LIKE search) -->
        <div>
            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 block ml-1">Organisasi</label>
            <input type="text" name="organisasi" value="<?= $search_criteria['organisasi'] ?? '' ?>" placeholder="Cari organisasi..." class="w-full border-none bg-slate-50 rounded-xl text-xs font-bold text-slate-600 focus:ring-2 focus:ring-brand-500/20 px-4 py-3 transition-all">
        </div>

        <!-- Filter: Status Kemahasiswaan → kolom status_kemahasiswaan (ENUM exact match) -->
        <div>
            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 block ml-1">Persetujuan Manajer Kemahasiswaan</label>
            <select name="status_kemahasiswaan" class="w-full border-none bg-slate-50 rounded-xl text-xs font-bold text-slate-600 focus:ring-2 focus:ring-brand-500/20 px-4 py-3 cursor-pointer appearance-none">
                <option value="">Semua Status</option>
                <option value="menunggu"  <?= ($search_criteria['status_kemahasiswaan'] ?? '') == 'menunggu'  ? 'selected' : '' ?>>Menunggu</option>
                <option value="disetujui" <?= ($search_criteria['status_kemahasiswaan'] ?? '') == 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
                <option value="ditolak"   <?= ($search_criteria['status_kemahasiswaan'] ?? '') == 'ditolak'   ? 'selected' : '' ?>>Ditolak</option>
            </select>
        </div>

        <!-- Tombol Filter dan Reset -->
        <div class="flex space-x-2">
            <button type="submit" class="btn-modern flex-1 inline-flex items-center justify-center px-4 py-3 bg-brand-600 hover:bg-brand-700 font-bold rounded-xl text-xs transition-all duration-300 shadow-sm hover:shadow-md active:scale-95">
                <i class="bi bi-search mr-2"></i> Cari
            </button>
            <a href="<?= BASE_URL ?>kegiatan/manage" class="inline-flex items-center justify-center w-12 h-12 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-xs transition-all duration-300 active:scale-95" title="Reset Filter">
                <i class="bi bi-arrow-counterclockwise text-sm"></i>
            </a>
        </div>
    </form>
</div>

<!-- Table Container -->
<div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden animate-in fade-in slide-in-from-bottom-5 duration-700 delay-300">
    <div class="overflow-x-auto min-w-full">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest">No. Kegiatan</th>
                    <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest hidden md:table-cell">Nama Kegiatan</th>
                    <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest hidden md:table-cell">Organisasi</th>
                    <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest hidden md:table-cell">Tanggal</th>
                    <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest text-center">Status Kemahasiswaan</th>
                    <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest text-center">Status Fasilitas</th>
                    <th class="px-8 py-6"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php if (empty($rows)) : ?>
                <tr>
                    <td colspan="7" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center">
                             <i class="bi bi-database-exclamation text-6xl text-slate-100 mb-6 group-hover:scale-110 transition-transform"></i>
                             <p class="text-slate-400 font-bold mb-4 opacity-60">Tidak ada data ditemukan.</p>
                             <a href="kegiatan" class="text-brand-600 text-sm font-bold hover:underline">Ajukan kegiatan pertama →</a>
                        </div>
                    </td>
                </tr>
                <?php else :
                foreach($rows as $row) :
                ?>
                <tr class="hover:bg-slate-50/50 transition-colors duration-200 group">
                    <!-- Nomor Kegiatan -->
                    <td class="px-8 py-6">
                        <span class="text-slate-600 text-sm font-mono"><?= htmlspecialchars($row->no_kegiatan ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                    <!-- Nama Kegiatan -->
                    <td class="px-8 py-6 hidden md:table-cell">
                        <span class="text-slate-900 font-semibold"><?= htmlspecialchars($row->nama_kegiatan, ENT_QUOTES, 'UTF-8') ?></span>
                        <p class="text-slate-400 text-xs mt-0.5"><?= htmlspecialchars($row->nama_ketua_pelaksana, ENT_QUOTES, 'UTF-8') ?></p>
                    </td>
                    <!-- Nama Organisasi -->
                    <td class="px-8 py-6 hidden md:table-cell">
                        <span class="text-slate-700 text-sm"><?= htmlspecialchars($row->organisasi, ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                    <!-- Tanggal Kegiatan -->
                    <td class="px-8 py-6 hidden md:table-cell">
                        <span class="text-slate-700 text-sm"><?= htmlspecialchars($row->tanggal_mulai, ENT_QUOTES, 'UTF-8') ?></span>
                        <?php if ($row->tanggal_mulai !== $row->tanggal_selesai) : ?>
                        <span class="text-slate-400 text-xs"> s/d <?= htmlspecialchars($row->tanggal_selesai, ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </td>
                    <!-- Status Kemahasiswaan (badge warna berdasarkan ENUM) -->
                    <td class="px-8 py-6 text-center">
                        <?php if ($row->status_kemahasiswaan === 'disetujui') : ?>
                        <span class="inline-block px-3 py-1 rounded-xl text-xs font-bold uppercase bg-green-100 text-green-700 border border-green-200">Disetujui</span>
                        <?php elseif ($row->status_kemahasiswaan === 'ditolak') : ?>
                        <span class="inline-block px-3 py-1 rounded-xl text-xs font-bold uppercase bg-red-100 text-red-700 border border-red-200">Ditolak</span>
                        <?php else : ?>
                        <span class="inline-block px-3 py-1 rounded-xl text-xs font-bold uppercase bg-amber-100 text-amber-700 border border-amber-200">Menunggu</span>
                        <?php endif; ?>
                    </td>
                    <!-- Status Umum / Fasilitas -->
                    <td class="px-8 py-6 text-center">
                        <?php if ($row->status_umum === 'disetujui') : ?>
                        <span class="inline-block px-3 py-1 rounded-xl text-xs font-bold uppercase bg-green-100 text-green-700 border border-green-200">Disetujui</span>
                        <?php elseif ($row->status_umum === 'ditolak') : ?>
                        <span class="inline-block px-3 py-1 rounded-xl text-xs font-bold uppercase bg-red-100 text-red-700 border border-red-200">Ditolak</span>
                        <?php else : ?>
                        <span class="inline-block px-3 py-1 rounded-xl text-xs font-bold uppercase bg-slate-100 text-slate-500 border border-slate-200">Menunggu</span>
                        <?php endif; ?>
                    </td>
                    <!-- Tombol Rincian -->
                    <td class="px-8 py-6 text-right">
                        <a href="kegiatan/detail/<?= $row->id ?>" class="inline-flex items-center px-6 py-2.5 bg-white border-2 border-slate-100 rounded-xl text-slate-600 font-bold text-sm tracking-tight transition-all duration-300 hover:border-brand-500 hover:text-brand-600 hover:shadow-xs group-active:scale-95">
                             <i class="bi bi-eye-fill mr-2"></i> Rincian
                        </a>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination Display -->
<?php if (!empty($rows)) : ?>
<div class="mt-10 mb-20">
    <div class="glass-panel p-6 rounded-3xl border-slate-200/60 shadow-sm flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center leading-none">
             <?php 
             $pagination_data['include_showing_statement'] = true;
             echo Modules::run('pagination/display_statement', $pagination_data); 
             ?>
        </div>
        <div class="flex items-center space-x-1">
             <?php 
             echo Modules::run('pagination/display_links', $pagination_data);
             ?>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function setPerPage() {
    const selectedIndex = document.querySelector('select[name="per_page"]').value;
    window.location.href = '<?= BASE_URL ?>administrators/set_per_page/' + selectedIndex;
}
</script>
