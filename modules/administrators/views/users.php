<!-- Dashboard Stats (Optional/Placeholder for better admin feel) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="card-admin relative overflow-hidden group">
        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-brand-50 rounded-full group-hover:scale-[1.25] transition-transform duration-500 flex items-center justify-center -rotate-12 translate-x-2 translate-y-2">
             <i class="bi bi-person-fill text-6xl text-brand-500/10"></i>
        </div>
        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Total Akun</p>
        <h3 class="text-3xl font-extrabold text-slate-900 group-hover:text-brand-600 transition-colors"><?= count($rows) ?> <span class="text-sm font-bold text-slate-400 ml-1">Admin</span></h3>
        <p class="mt-4 text-xs font-semibold text-emerald-500 flex items-center">
             <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2"></span> Sistem Aktif Sekarang
        </p>
    </div>

    <div class="flex items-center justify-center">
        <a href="administrators/add_user" class="btn-modern !py-6 w-full text-center flex flex-col items-center group">
            <div class="w-10 h-10 bg-white/20 rounded-xl mb-3 flex items-center justify-center group-hover:scale-110 transition-transform">
                 <i class="bi bi-plus-lg text-2xl"></i>
            </div>
            <span>Tambah User Baru</span>
        </a>
    </div>
</div>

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

<!-- Table Container -->
<div class="bg-white rounded-[2rem] border border-slate-200/60 shadow-sm overflow-hidden animate-in fade-in slide-in-from-bottom-5 duration-700 delay-300">
    <div class="overflow-x-auto min-w-full">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest hidden md:table-cell">Username</th>
                    <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Status Aktif</th>
                    <th class="px-8 py-6 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php if (empty($rows)) : ?>
                <tr>
                    <td colspan="4" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center">
                             <i class="bi bi-database-exclamation text-6xl text-slate-100 mb-6 group-hover:scale-110 transition-transform"></i>
                             <p class="text-slate-400 font-bold mb-4 opacity-60">Belum ada data user ditemukan.</p>
                             <a href="administrators/create" class="text-brand-600 text-sm font-bold hover:underline">Mulai dengan baris pertama →</a>
                        </div>
                    </td>
                </tr>
                <?php else : 
                foreach($rows as $row) : 
                    $is_active = $row->active === 1;
                ?>
                <tr class="hover:bg-slate-50/50 transition-colors duration-200 group">
                    <td class="px-8 py-6 hidden md:table-cell">
                        <span class="text-slate-900 font-bold text-lg"><?= out($row->username) ?></span>
                    </td>
                    <td class="px-8 py-6 hidden md:table-cell">
                        <span class="text-slate-900 font-bold text-lg"><?= $is_active ? 'Aktif' : 'Tidak Aktif' ?></span>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <a href="administrators/user_profile/<?= $row->id ?>" class="inline-flex items-center px-6 py-2.5 bg-white border-2 border-slate-100 rounded-xl text-slate-600 font-bold text-sm tracking-tight transition-all duration-300 hover:border-brand-500 hover:text-brand-600 hover:shadow-xs group-active:scale-95">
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
