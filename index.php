<?php
session_start();
if (isset($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    header('Location: vue/' . ($role === 'admin' ? 'dashboard_admin.php' : 'dashboard_formateur.php'));
} else {
    header('Location: vue/login.php');
}
exit;
