<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
if (is_post() && csrf_valid()) {
    admin_logout(true);
    session_boot();
    flash('success', 'Anda telah keluar.');
}
redirect(url('admin/login.php'));
