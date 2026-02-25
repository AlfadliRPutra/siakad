<?php
require_once __DIR__ . '/config.php';

$user = current_user();
if (!$user) {
    header('Location: /login.php');
    exit;
}

switch ($user['role']) {
    case 'superadmin':
        header('Location: /superadmin/index.php');
        break;
    case 'admin':
        header('Location: /admin/index.php');
        break;
    case 'tutor':
        header('Location: /tutor/index.php');
        break;
    case 'peserta':
        header('Location: /peserta/index.php');
        break;
    default:
        echo "Role tidak dikenali.";
}
exit;
