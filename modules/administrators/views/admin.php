<?php 
require __DIR__ . '/admin_header.php'; 
require __DIR__ . '/admin_nav.php'; 
?>

<main class="flex-grow min-h-screen bg-slate-50 flex flex-col pt-8 pb-12 overflow-x-hidden transition-all duration-300">
    <div class="max-w-7xl mx-auto px-6 w-full flex-grow flex flex-col">
        <!-- Dashboard Header -->
        <div class="flex items-center justify-between mb-12 animate-in fade-in slide-in-from-top-4 duration-700">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight mb-2 truncate text-brand-600">
                    <?= $page_title ?? 'Dashboard' ?>
                </h1>
                <p class="text-slate-500 font-medium text-sm tracking-tight hidden md:block">
                    <?= $page_description ?? 'Dashboard kelola data kegiatan.' ?>
                </p>
            </div>
            
            <div class="flex items-center space-x-4">
                <a href="administrators/update_your_details">
                    <div class="bg-white rounded-2xl p-4 flex items-center space-x-3 shadow-sm border border-slate-200/60 transition-transform hover:-translate-y-1">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center text-center text-white font-bold text-sm">
                            <i class="bi bi-person-fill text-xl opacity-80"></i>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-sm font-bold text-slate-900 truncate"><?= $token['user_obj']->username ?? 'Administrator' ?></span>
                            <span class="text-[0.65rem] font-medium text-slate-400 truncate uppercase tracking-widest leading-none mt-1">Super Admin</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Main Content Area with Modern Styling -->
        <div class="animate-in fade-in animate-duration-700 delay-200 flex-grow w-full">
            <div class="card-admin w-full">
                <!-- Data injection point -->
                <?= display($data) ?>
            </div>
        </div>

        <!-- Sticky Bottom Mobile Nav indicator or other stuff -->
        <div class="mt-20 pt-8 border-t border-slate-200/60 flex items-center justify-between">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest leading-none">
                &copy; <?= date('Y') ?> SIGMA - Sistem Informasi Kegiatan Mahasiswa
            </p>
        </div>
    </div>
</main>

<script src="templates_module/js/admin.js"></script>
    </div>
    <?= $additional_includes_btm ?? '' ?>
</body>
</html>