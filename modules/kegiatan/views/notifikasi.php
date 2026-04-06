<?php 
require __DIR__ . '/header.php'; 
require __DIR__ . '/nav.php'; 
?>
<main class="max-w-4xl mx-auto px-4 py-12 md:py-24 relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-brand-200/30 rounded-full blur-3xl -z-10 animate-pulse"></div>
    <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-brand-100/40 rounded-full blur-3xl -z-10"></div>

    <div class="glass-card p-8 md:p-16 text-center animate-in fade-in zoom-in duration-700 shadow-2xl relative overflow-hidden">
        <!-- Success Check Icon with Glow -->
        <div class="relative inline-block mb-10">
            <div class="absolute inset-0 bg-brand-400 rounded-full blur-2xl opacity-40 animate-pulse"></div>
            <div class="relative w-24 h-24 bg-gradient-to-br from-brand-500 to-brand-600 rounded-3xl flex items-center justify-center shadow-2xl transform rotate-3 hover:rotate-0 transition-transform duration-500">
                <i class="bi bi-check-lg text-5xl text-white"></i>
            </div>
        </div>

        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-slate-900 mb-6 bg-clip-text text-transparent bg-gradient-to-r from-brand-700 to-brand-500 pb-1">
            <?= $judul ?>
        </h1>
        
        <div class="max-w-2xl mx-auto space-y-6">
            <div class="text-slate-600 text-lg md:text-xl font-medium leading-relaxed">
                <?= $pesan ?>
            </div>
            
            <div class="bg-brand-50/50 border border-brand-100 rounded-2xl p-6 mb-8 inline-block">
                <p class="text-brand-800 font-bold mb-2 uppercase tracking-widest text-xs">Apa selanjutnya?</p>
                <p class="text-brand-700 text-sm font-medium">Tim teknis kami akan segera meninjau laporan Anda. Kami akan menghubungi Anda jika memerlukan informasi tambahan.</p>
            </div>
        </div>

        <div class="pt-10 flex flex-col md:flex-row items-center justify-center gap-4">
            <a href="<?= BASE_URL ?>" class="btn-modern min-w-[200px] flex items-center justify-center">
                <i class="bi bi-arrow-left mr-2"></i> Kembali ke Beranda
            </a>
            <button onclick="window.print()" class="px-8 py-4 rounded-xl border-2 border-slate-200 text-slate-600 font-bold hover:bg-slate-50 transition-all duration-300 flex items-center">
                <i class="bi bi-printer mr-2"></i> Cetak Bukti
            </button>
        </div>

        <!-- Decorative particles -->
        <div class="absolute top-10 left-10 w-2 h-2 bg-brand-300 rounded-full animate-ping opacity-60"></div>
        <div class="absolute bottom-20 right-10 w-3 h-3 bg-brand-400 rounded-full animate-bounce opacity-40"></div>
    </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>