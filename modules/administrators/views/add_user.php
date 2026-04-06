<!-- Header section -->
<div class="mb-10 flex items-center justify-between">
    <a href="<?= $cancel_url ?>" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-brand-600 transition-colors duration-200 uppercase tracking-[0.2em] group">
        <i class="bi bi-arrow-left text-lg mr-3 transform group-hover:-translate-x-1 transition-transform"></i> Kembali
    </a>
</div>

<div class="animate-in fade-in slide-in-from-bottom-8 duration-700">
    <div class="mb-12">
        <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 mb-3 lowercase first-letter:uppercase leading-tight"><?= $headline ?></h1>
        <p class="text-slate-500 font-medium text-lg leading-relaxed max-w-xl italic opacity-80">
             Silakan atur rincian user SIGMA dengan teliti.
        </p>
    </div>

    <?= validation_errors() ?>

    <div class="card-admin p-10 md:p-14 shadow-2xl relative overflow-hidden group">
        <!-- Decoration -->
        <div class="absolute -top-12 -right-12 w-32 h-32 bg-brand-50 rounded-full blur-3xl opacity-60 group-hover:scale-125 transition-transform duration-700"></div>

        <form action="<?= $form_location ?>" method="post" class="space-y-10 relative">
            <?php
            if (!isset($_SESSION['csrf_token'])) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
            echo form_hidden('csrf_token', $_SESSION['csrf_token']);
            ?>
            <div>
                <label for="username" class="label-modern !mb-3">Username Admin*</label>
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-300 group-focus-within:text-brand-500 transition-colors">
                        <i class="bi bi-person-badge-fill text-lg"></i>
                    </span>
                    <input type="text" class="input-sleek w-full !pl-12 !h-16 text-lg font-bold text-slate-900" id="username" name="username" value="<?= $username ?>" placeholder="Contoh: admin_pusat" autocomplete="off" required />
                </div>
                <p class="mt-3 text-xs text-slate-400 font-bold ml-1 uppercase tracking-widest leading-none">Gunakan huruf, angka, dan garis bawah saja.</p>
            </div>

            <div class="h-px bg-slate-100/80"></div>

            <div class="flex items-center justify-between group/status font-bold cursor-pointer bg-slate-50 p-6 rounded-[1.5rem] border-2 border-slate-100/50 hover:border-brand-100 hover:bg-brand-50/10 transition-all">
                <div>
                     <p class="text-slate-800 text-sm mb-1">Status Aktivitas Akun</p>
                     <p class="text-slate-400 text-xs italic tracking-tight font-medium">Jika ini dimatikan, akun tidak bisa masuk ke sistem.</p>
                </div>
                
                <label class="relative inline-flex items-center cursor-pointer select-none">
                    <input type="checkbox" name="active" class="sr-only peer" value="1" <?= ($active == 1) ? 'checked' : '' ?>>
                    <div class="w-16 h-10 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-8 after:w-8 after:transition-all peer-checked:bg-brand-500 shadow-sm border-2 border-white"></div>
                </label>
            </div>

            <div class="pt-8 flex flex-col md:flex-row items-center gap-4">
                <button type="submit" name="submit" value="Submit" class="btn-modern w-full md:flex-grow !py-5 text-lg font-extrabold tracking-tight">
                    <i class="bi bi-check-circle-fill mr-3"></i> Simpan Record Admin
                </button>
                <a href="<?= $cancel_url ?>" class="w-full md:w-auto px-10 py-5 rounded-2xl border-2 border-slate-100 text-slate-400 font-bold text-sm tracking-widest uppercase hover:bg-slate-50 transition-all text-center">
                    Batal
                </a>
            </div>

            <?php if (isset($id)) : ?>
            <div class="mt-10 pt-8 border-t-2 border-dashed border-slate-100 text-center">
                <a href="<?= $update_password_url ?>" class="inline-flex items-center text-xs font-extrabold text-brand-600 hover:text-brand-700 transition-colors uppercase tracking-[0.2em] group">
                    <i class="bi bi-shield-lock-fill mr-3 opacity-60 group-hover:scale-125 transition-transform"></i> Pengaturan Kata Sandi →
                </a>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>