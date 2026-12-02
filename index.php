<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: index.php
 */
require_once __DIR__ . '/config/functions.php';

if (is_logged_in()) {
    header('Location: ' . base_url('modules/dashboard/index.php'));
} else {
    header('Location: ' . base_url('portal.php'));
}
exit;
