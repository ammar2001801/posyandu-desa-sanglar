<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: layouts/header.php
 */
if (ob_get_level() === 0) {
    ob_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

// Pastikan user sudah login
require_login();
$user = current_user();

$pageTitle = $pageTitle ?? 'Sistem Informasi Posyandu Digital';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <title><?= htmlspecialchars($pageTitle) ?> - <?= htmlspecialchars(get_setting('nama_posyandu', 'Posyandu Desa Sanglar')) ?></title>
    
    <!-- Google Fonts: Plus Jakarta Sans & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <!-- Custom Application CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=7.0') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/print.css?v=7.0') ?>" media="print">
</head>
<body class="aurora-canvas">
    <!-- Ambient Floating Rose-Pink Aurora Orbs -->
    <div class="aurora-bg-orbs" aria-hidden="true">
        <span class="aurora-orb orb-1"></span>
        <span class="aurora-orb orb-2"></span>
        <span class="aurora-orb orb-3"></span>
    </div>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <div class="app-wrapper">
