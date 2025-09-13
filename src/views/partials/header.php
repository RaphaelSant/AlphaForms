<!doctype html>
<html lang="pt-br">

<head>
    <title><?php echo $pageTitle ?? 'AlphaForms'; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/dist/css/adminx.css" media="screen">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/public/css/adminx.css" media="screen">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>
    <div class="adminx-container">
        <?php
        // Inclui o menu lateral a partir do arquivo separado
        include __DIR__ . '/sidebar.php';
        ?>