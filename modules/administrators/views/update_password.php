<div class="mb-10 flex items-center justify-between">
    <a href="administrators/update_your_details" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-brand-600 transition-colors duration-200 uppercase tracking-[0.2em] group">
        <i class="bi bi-arrow-left text-lg mr-3 transform group-hover:-translate-x-1 transition-transform"></i> Kembali
    </a>
</div>

<div class="animate-in fade-in slide-in-from-bottom-8 duration-700">
    <div class="mb-12">
        <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 mb-3 lowercase first-letter:uppercase leading-tight"><?= $headline ?></h1>
        <p class="text-slate-500 font-medium text-lg leading-relaxed max-w-xl italic opacity-80">
             Silakan atur rincian akun pengelola sistem dengan teliti.
        </p>
    </div>

    <?= validation_errors() ?>

    <div class="card-admin p-10 md:p-14 shadow-2xl relative overflow-hidden group">
        <?= form_open($form_location) ?>

        <div>
            <label for="password" class="label-modern !mb-3">New Password*</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-300 group-focus-within:text-brand-500 transition-colors">
                    <i class="bi bi-key text-lg"></i>
                </span>
                <input type="password" class="input-sleek w-full !pl-12 !h-16 text-lg font-bold text-slate-900" id="password" name="password" placeholder="Tuliskan password baru" autocomplete="off" required />
            </div>
            <p class="mt-3 text-xs text-slate-400 font-bold ml-1 uppercase tracking-widest leading-none">Gunakan huruf, angka, dan garis bawah saja.</p>
        </div>

        <div class="space-y-6">&nbsp;</div>

        <div>
            <label for="confirm_password" class="label-modern !mb-3">Konfirmasi Password*</label>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-300 group-focus-within:text-brand-500 transition-colors">
                    <i class="bi bi-key-fill text-lg"></i>
                </span>
                <input type="password" class="input-sleek w-full !pl-12 !h-16 text-lg font-bold text-slate-900" id="confirm_password" name="confirm_password" placeholder="Tuliskan kembali password baru Anda" autocomplete="off" required />
            </div>
        </div>
            
        <div class="pt-8 flex flex-col md:flex-row items-center gap-4">
            <button type="submit" name="submit" value="Submit" class="btn-modern w-full md:flex-grow !py-5 text-lg font-extrabold tracking-tight">
                <i class="bi bi-check-circle-fill mr-3"></i> Ubah Password
            </button>
            <a href="administrators/update_your_details" class="w-full md:w-auto px-10 py-5 rounded-2xl border-2 border-slate-100 text-slate-400 font-bold text-sm tracking-widest uppercase hover:bg-slate-50 transition-all text-center">
                Batal
            </a>
        </div>
            
        <?= form_close() ?>
    </div>
</div>