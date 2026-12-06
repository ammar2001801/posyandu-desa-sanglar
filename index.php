<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: index.php
 * Halaman Awal: Langsung mengarahkan ke Login Petugas/Kader atau Dashboard jika sudah login.
 * Portal Warga Publik tetap dapat diakses melalui /portal.php
 */
require_once __DIR__ . '/config/functions.php';

if (is_logged_in()) {
    header('Location: ' . base_url('modules/dashboard/index.php'));
} else {
    header('Location: ' . base_url('auth/login.php'));
}
exit;
