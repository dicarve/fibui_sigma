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
    
    <?= $additional_includes_top ?? '' ?>
    <title><?= $page_title ?? 'Admin Panel' ?> | SIGMA</title>
</head>
<body class="h-full bg-slate-50 antialiased font-sans flex flex-col md:flex-row admin-bg">
    <div class="admin-content flex flex-col md:flex-row w-full h-full">