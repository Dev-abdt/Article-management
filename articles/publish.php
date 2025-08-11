<?php
/**
 * صفحة نشر المقال من المسودة
 */
require_once '../includes/header.php';
require_once '../classes/Article.php';

// التحقق من تسجيل الدخول
checkLogin();

// التحقق من وجود معرف المقال
if (!isset($_GET['id']) || empty($_GET['id'])) {
    displayMessage('معرف المقال غير صالح!', 'danger');
    redirect(BASE_URL . '/profile.php');
}

// إنشاء كائن المقال
$article = new Article($db);
$article->id = $_GET['id'];

// قراءة بيانات المقال
if (!$article->readOne()) {
    displayMessage('المقال غير موجود!', 'danger');
    redirect(BASE_URL . '/profile.php');
}

// التحقق من صلاحية النشر (المالك أو المسؤول)
if ($article->user_id != $_SESSION['user_id'] && !isAdmin()) {
    displayMessage('ليس لديك صلاحية لنشر هذا المقال!', 'danger');
    redirect(BASE_URL . '/profile.php');
}

// التحقق من أن المقال مسودة
if ($article->status != 'draft') {
    displayMessage('هذا المقال منشور بالفعل!', 'info');
    redirect(BASE_URL . '/profile.php');
}

// تغيير حالة المقال إلى منشور
$article->status = 'published';

// محاولة تحديث المقال
if ($article->update()) {
    // عرض رسالة نجاح
    displayMessage('تم نشر المقال بنجاح!', 'success');
} else {
    // عرض رسالة خطأ
    displayMessage('حدث خطأ أثناء نشر المقال!', 'danger');
}

// إعادة التوجيه إلى صفحة الملف الشخصي
redirect(BASE_URL . '/profile.php');
?>
