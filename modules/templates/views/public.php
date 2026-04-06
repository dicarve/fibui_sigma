<!DOCTYPE html>
<html lang="en">
<head>
    <base href="<?= BASE_URL ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | SIGMA</title>
    
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>css/tailwind.css">

    <!-- Project Assets -->
    <link rel="stylesheet" href="<?= BASE_URL ?>images/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/app.css">

    <?= $additional_includes_top ?? '' ?>
</head>
<body class="antialiased font-sans public-bg">
<?php require __DIR__ . '/../../kegiatan/views/nav.php'; ?>
<main class="max-w-4xl mx-auto px-4 py-12 md:py-20 relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-brand-200/30 rounded-full blur-3xl -z-10"></div>
    <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-brand-100/40 rounded-full blur-3xl -z-10"></div>

    <div class="text-center mb-12 animate-in fade-in slide-in-from-bottom-5 duration-700">
        <?= display($data) ?>
    </div>

    <div class="text-center mb-12 flex items-center justify-center space-x-4">
        <?php
        echo anchor(BASE_URL, 'Beranda', ['class' => 'btn-modern']);
        ?>
    </div>
</main>
<?= $additional_includes_btm ?? '' ?>
<?php require __DIR__ . '/../../kegiatan/views/footer.php'; ?>
