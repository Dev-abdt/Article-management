<?php
/**
 * صفحة حذف المستخدم (للأدمن)
 */
require_once '../includes/header.php';
require_once '../classes/User.php';

// التحقق من صلاحيات الأدمن
checkLogin();
checkAdmin();

// التحقق من وجود معرف المستخدم
if (!isset($_GET['id']) || empty($_GET['id'])) {
    displayMessage('معرف المستخدم غير صالح!', 'danger');
    redirect(BASE_URL . '/admin/users.php');
}

// التحقق من أن المستخدم لا يحاول حذف نفسه
if ($_GET['id'] == $_SESSION['user_id']) {
    displayMessage('لا يمكنك حذف حسابك الخاص!', 'danger');
    redirect(BASE_URL . '/admin/users.php');
}

// إنشاء كائن المستخدم
$user = new User($db);
$user->id = $_GET['id'];

// قراءة بيانات المستخدم
if (!$user->readOne()) {
    displayMessage('المستخدم غير موجود!', 'danger');
    redirect(BASE_URL . '/admin/users.php');
}

// محاولة حذف المستخدم
if ($user->delete()) {
    // عرض رسالة نجاح
    displayMessage('تم حذف المستخدم بنجاح!', 'success');
} else {
    // عرض رسالة خطأ
    displayMessage('حدث خطأ أثناء حذف المستخدم!', 'danger');
}

// إعادة التوجيه إلى صفحة إدارة المستخدمين
redirect(BASE_URL . '/admin/users.php');
?>
