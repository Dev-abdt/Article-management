<?php
/**
 * صفحة حذف المقال
 */
require_once '../includes/header.php';
require_once '../classes/Article.php';

// التحقق من تسجيل الدخول
checkLogin();

// التحقق من وجود معرف المقال
if (!isset($_GET['id']) || empty($_GET['id'])) {
    displayMessage('معرف المقال غير صالح!', 'danger');
    redirect(BASE_URL . '/index.php');
}

// إنشاء كائن المقال
$article = new Article($db);
$article->id = $_GET['id'];

// قراءة بيانات المقال
if (!$article->readOne()) {
    displayMessage('المقال غير موجود!', 'danger');
    redirect(BASE_URL . '/index.php');
}

// التحقق من صلاحية الحذف (المالك أو المسؤول)
if ($article->user_id != $_SESSION['user_id'] && !isAdmin()) {
    displayMessage('ليس لديك صلاحية لحذف هذا المقال!', 'danger');
    redirect(BASE_URL . '/index.php');
}

// حذف صورة المقال إذا وجدت
if (!empty($article->image) && file_exists(UPLOADS_PATH . '/' . $article->image)) {
    unlink(UPLOADS_PATH . '/' . $article->image);
}

// محاولة حذف المقال
if ($article->delete()) {
    // عرض رسالة نجاح
    displayMessage('تم حذف المقال بنجاح!', 'success');
} else {
    // عرض رسالة خطأ
    displayMessage('حدث خطأ أثناء حذف المقال!', 'danger');
}

// إعادة التوجيه إلى الصفحة الرئيسية
redirect(BASE_URL . '/index.php');
?>
