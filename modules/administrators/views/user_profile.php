<!-- Breadcrumbs or simple back button -->
<div class="mb-10 flex items-center justify-between">
    <a href="<?= $back_url ?>" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-brand-600 transition-colors duration-200 uppercase tracking-[0.2em] group">
        <i class="bi bi-arrow-left text-lg mr-3 transform group-hover:-translate-x-1 transition-transform"></i> Kembali ke Daftar
    </a>
</div>

<div class="animate-in fade-in slide-in-from-bottom-6 duration-700">
    <!-- Main Headline with subtle accents -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 mb-3 leading-tight"><?= $headline ?></h1>
            <p class="text-slate-500 font-medium text-lg leading-relaxed max-w-xl italic opacity-80">
                Detail user SIGMA yang terdaftar pada database.
            </p>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="<?= BASE_URL ?>administrators/add_user/<?= $update_id ?>" class="btn-modern !py-3 inline-flex items-center text-sm">
                <i class="bi bi-pencil-square mr-2"></i> Sunting Akun
            </a>
            <a href="<?= BASE_URL ?>administrators/update_password/<?= $update_id ?>" class="btn-modern !py-3 inline-flex items-center text-sm">
                <i class="bi bi-key mr-2"></i>Ganti Kata Sandi
            </a>
            <?php if ($is_own_account === false) : ?>
            <a href="<?= BASE_URL ?>administrators/delete_conf/<?= $update_id ?>" class="px-6 py-3 rounded-xl border-2 border-rose-100 bg-rose-50/50 text-rose-500 font-bold text-sm tracking-tight hover:bg-rose-100 transition-all">
                <i class="bi bi-person-x-fill mr-2"></i> Hapus
            </a>
            <?php endif; ?>
        </div>
    </div>

    <?= flashdata() ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Sidebar profile/avatar card -->
        <div class="md:col-span-1">
            <div class="card-admin text-center !p-10 sticky top-24">
                <div class="relative inline-block mb-8 group overflow-hidden">
                    <div class="absolute inset-0 bg-brand-200/40 rounded-3xl blur-2xl group-hover:scale-125 transition-transform duration-500"></div>
                    <div class="relative w-32 h-32 bg-slate-50 rounded-3xl border-2 border-white shadow-sm flex items-center justify-center text-4xl font-extrabold text-slate-300 transform group-hover:rotate-6 transition-transform">
                         <?= strtoupper(substr($username, 0, 1)) ?>
                    </div>
                </div>
                <h3 class="text-2xl font-extrabold text-slate-900 mb-2"><?= $realname ?></h3>
                <span class="inline-flex items-center bg-slate-100 text-slate-500 text-[0.65rem] font-bold px-4 py-1.5 rounded-full uppercase tracking-widest leading-none mb-6">
                     <?= $username ?>
                </span>
                
                <div class="h-px bg-slate-100 w-full mb-6"></div>
                
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Terakhir Login:</p>
                <p class="text-sm font-semibold text-slate-600 mb-6"><?= $last_login ?></p>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="md:col-span-2 space-y-6 animate-in fade-in slide-in-from-right-8 duration-700 delay-300">
            <div class="card-admin relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-8 opacity-[0.03] group-hover:scale-110 transition-transform">
                     <i class="bi bi-info-circle-fill text-8xl"></i>
                </div>
                
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mb-10 border-b border-slate-100 pb-4 flex items-center">
                    <i class="bi bi-server mr-3 opacity-50"></i> Informasi Database
                </h4>
                
                <div class="space-y-10">
                    <div class="flex flex-col md:flex-row md:items-center justify-between group/row">
                        <span class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-2 md:mb-0">Nama Pengguna</span>
                        <span class="text-lg font-bold text-slate-900 bg-slate-50"><?= $realname ?></span>
                    </div>
                </div>

                <div class="space-y-10">
                    <div class="flex flex-col md:flex-row md:items-center justify-between group/row">
                        <span class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-2 md:mb-0">Username</span>
                        <span class="text-lg font-bold text-slate-900 bg-slate-50"><?= $username ?></span>
                    </div>
                </div>
            </div>

            <div class="card-admin group">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mb-10 border-b border-slate-100 pb-4 flex items-center">
                    <i class="bi bi-toggle-on mr-3 opacity-50"></i> Status Akun
                </h4>
                
                <div class="flex items-center justify-between">
                     <div>
                         <p class="text-sm font-bold text-slate-800 mb-1">Akses Login Sistem</p>
                     </div>
                     
                     <div class="relative inline-flex items-center cursor-pointer">
                        <?php $is_active = ($active === 1); ?>
                        <div class="w-14 h-8 bg-slate-100 rounded-full flex items-center p-1 border-2 <?= $is_active ? 'border-emerald-500/20' : 'border-slate-200' ?> shadow-inner">
                            <div class="w-6 h-6 rounded-full shadow-md transform <?= $is_active ? 'bg-emerald-500 translate-x-6' : 'bg-slate-300 translate-x-0' ?> transition-all duration-500"></div>
                        </div>
                        <span class="ml-4 text-xs font-bold uppercase tracking-widest <?= $is_active ? 'text-emerald-600' : 'text-slate-400' ?>"><?= $active_formatted ?></span>
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>