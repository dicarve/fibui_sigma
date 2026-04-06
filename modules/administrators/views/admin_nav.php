<?php 
$token = $this->tokens->attempt_get_valid_token();
if ($token !== false) : 
    $current_url = current_url();
?>
<aside class="w-full md:w-72 md:h-screen md:sticky md:top-0 bg-slate-100/80 backdrop-blur-xl border-r border-slate-200/60 p-6 flex flex-col z-[100] transition-all duration-300">
    <!-- Logo & Brand -->
    <div class="items-center space-x-3 mb-6 group">
        <div class="items-center justify-center">
            <img src="<?= BASE_URL ?>images/logo.png" alt="Logo" class="w-auto object-contain" />
        </div>
        <div class="space-y-2">&nbsp;</div>
        <div class="items-center">
            <div class="text-xl font-extrabold tracking-tight text-slate-900 leading-non text-center">SIGMA</div>
            <div class="text-[0.6rem] font-bold tracking-widest text-brand-600 uppercase mt-1 text-center">Admin Panel</div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-grow flex flex-col space-y-1">
        <p class="text-[0.65rem] font-bold text-slate-400 uppercase tracking-[0.2em] mb-4 ml-4">Utama</p>
        
        <a href="administrators/add_kegiatan" class="sidebar-item <?= strpos($current_url, 'administrators/add_kegiatan') !== false ? 'active' : '' ?>">
            <i class="bi bi-plus-circle-fill text-xl mr-3 opacity-80"></i> Tambah Kegiatan
        </a>

        <a href="kegiatan/manage" class="sidebar-item <?= strpos($current_url, 'kegiatan/manage') !== false ? 'active' : '' ?>">
            <i class="bi bi-inbox-fill text-xl mr-3 opacity-80"></i> Kegiatan
        </a>

        <a href="administrators/users" class="sidebar-item <?= strpos($current_url, 'administrators/users') !== false ? 'active' : '' ?>">
            <i class="bi bi-people-fill text-xl mr-3 opacity-80"></i> Pengelola
        </a>

        <div class="h-px bg-slate-200 my-4 mx-4"></div>
        <p class="text-[0.65rem] font-bold text-slate-400 uppercase tracking-[0.2em] mb-4 ml-4">Akun</p>

        <a href="administrators/update_your_details" class="sidebar-item <?= strpos($current_url, "user_profile/") !== false ? 'active' : '' ?>">
            <i class="bi bi-person-fill text-xl mr-3 opacity-80"></i> Profil Saya
        </a>
        
        <a href="administrators/logout" class="sidebar-item text-rose-500 hover:text-rose-600 hover:bg-rose-50">
            <i class="bi bi-box-arrow-right text-xl mr-3 opacity-80"></i> Log Out
        </a>
    </nav>
</aside>
<?php endif; ?>