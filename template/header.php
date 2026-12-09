<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Lab10Web - PHP OOP, CRUD &amp; Autentikasi</title>
<link rel="stylesheet" href="<?= htmlspecialchars(Auth::url('assets/style.css'), ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
<header class="top"><div class="wrap"><h1>Lab10Web</h1><p>Aplikasi Manajemen Artikel · PHP OOP, Modular &amp; Autentikasi</p></div></header>
<div class="wrap layout">
<?php require __DIR__ . '/sidebar.php'; ?>
<main>
