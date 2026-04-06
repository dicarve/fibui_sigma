<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <base href="<?= BASE_URL ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>css/tailwind.css">

    <!-- Assets -->
    <link rel="stylesheet" href="<?= BASE_URL ?>images/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/app.css">
    
    <title>Login Admin | SIGMA</title>
</head>
<body class="h-full bg-slate-50 antialiased font-sans flex flex-col md:flex-row admin-bg">
<div class="admin-content flex flex-col w-full h-full">
    <main class="min-h-screen flex items-center justify-center p-6 relative overflow-hidden">
        <div class="w-full max-w-md mt-10">
            <!-- Logo/Brand -->
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center">
                    <img src="<?= BASE_URL ?>images/logo.png" alt="Logo" class="h-20 w-auto" />
                </div>
                <div class="space-y-2"></div>
                <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-4 pb-2">Admin SIGMA</h2>
            </div>

            <div class="glass-card p-8 md:p-10 shadow-2xl relative">
                <!-- Glass highlight decoration -->
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-brand-400/50 to-transparent"></div>

                <?php
                $error = flashdata();
                if ($error) : ?>
                    <div class="bg-rose-50 border border-rose-100 p-4 rounded-xl mb-6 text-sm font-bold flex items-start space-x-3">
                        <span><?= $error ?></span>
                    </div>
                <?php endif; ?>
                
                <form action="<?= $form_location ?>" method="post" class="space-y-6">
                    <?php
                    if (!isset($_SESSION['csrf_token'])) {
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    }
                    echo form_hidden('csrf_token', $_SESSION['csrf_token']);
                    ?>
                    <div>
                        <label for="username" class="label-modern">Nama User</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-brand-500 transition-colors">
                                <i class="bi bi-person-fill"></i>
                            </span>
                            <input type="text" class="input-sleek w-full !pl-11" id="username" name="username" placeholder="Masukkan username admin" required />
                        </div>
                    </div>

                    <div>
                        <label for="password" class="label-modern">Kata Sandi</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-brand-500 transition-colors">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" class="input-sleek w-full !pl-11" id="password" name="password" placeholder="••••••••" required />
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="flex items-center space-x-3 cursor-pointer group">
                            <div class="relative w-5 h-5 border-2 border-slate-200 rounded-md group-hover:border-brand-300 transition-colors bg-white">
                                <input type="checkbox" name="remember" class="absolute inset-0 opacity-0 cursor-pointer peer z-10" value="1">
                                <div class="absolute inset-0 flex items-center justify-center text-brand-600 opacity-0 peer-checked:opacity-100 transition-opacity scale-75 peer-checked:scale-100">
                                    <i class="bi bi-check-lg text-lg font-bold"></i>
                                </div>
                            </div>
                            <span class="text-sm font-semibold text-slate-500 group-hover:text-slate-600 transition-colors">Ingat Saya</span>
                        </label>
                        <a href="#" class="text-sm font-bold text-brand-600 hover:text-brand-700 transition-colors hover:underline underline-offset-4 decoration-2">Lupa Sandi?</a>
                    </div>

                    <button class="btn-modern w-full py-4 text-lg" type="submit">
                        <i class="bi bi-box-arrow-in-right mr-2"></i> Masuk Sekarang
                    </button>
                </form>
            </div>

            <div class="text-center mt-12 animate-in fade-in duration-1000 delay-500">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest leading-loose">
                    &copy; <?= date('Y') ?> Unit Pelayanan Umum<br>
                    Fakultas Ilmu Pengetahuan Budaya UI
                </p>
                <div class="flex items-center justify-center space-x-6 mt-6 opacity-30">
                    <div class="w-8 h-px bg-slate-300"></div>
                    <div class="w-1.5 h-1.5 rounded-full bg-slate-300"></div>
                    <div class="w-8 h-px bg-slate-300"></div>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>