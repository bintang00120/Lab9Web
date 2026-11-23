<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab9Web - Aplikasi PHP Modular</title>
    <link rel="stylesheet" href="<?= e(basePath()) ?>/assets/css/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Aplikasi PHP Modular</h1>
        <p>Praktikum 9 &mdash; Pemisahan template, function, dan routing</p>
    </header>
    <nav>
        <a class="<?= menuAktif('dashboard') ?>" href="<?= e(url('dashboard')) ?>">Dashboard</a>
        <a class="<?= menuAktif('home') ?>" href="<?= e(url('home')) ?>">Home</a>
        <a class="<?= menuAktif('profil') ?>" href="<?= e(url('profil')) ?>">Profil</a>
        <a class="<?= menuAktif('kontak') ?>" href="<?= e(url('kontak')) ?>">Kontak</a>
        <a class="<?= menuAktif('fungsi') ?>" href="<?= e(url('fungsi')) ?>">Function</a>
        <a class="<?= menuAktif('barang') ?>" href="<?= e(url('barang/list')) ?>">Data Barang</a>
    </nav>
    <main>
        <?php tampilkanFlash(); ?>
