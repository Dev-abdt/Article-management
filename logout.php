<?php
/**
 * صفحة تسجيل الخروج
 */
require_once 'includes/header.php';

// التحقق من حالة تسجيل الدخول
if (isLoggedIn()) {
    // حذف متغيرات الجلسة
    unset($_SESSION['user_id']);
    unset($_SESSION['username']);
    unset($_SESSION['user_role']);
    unset($_SESSION['full_name']);
    
    // تدمير الجلسة
    session_destroy();
    
    // عرض رسالة نجاح
    displayMessage('تم تسجيل الخروج بنجاح!', 'success');
}

// إعادة التوجيه إلى صفحة تسجيل الدخول
redirect(BASE_URL . '/login.php');
?>
