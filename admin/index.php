<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
redirect(url('admin/' . (admin_logged_in() ? 'dashboard.php' : 'login.php')));
