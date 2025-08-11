<?php
/**
 * صفحة تعديل المستخدم (للأدمن)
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

// إنشاء كائن المستخدم
$user = new User($db);
$user->id = $_GET['id'];

// قراءة بيانات المستخدم
if (!$user->readOne()) {
    displayMessage('المستخدم غير موجود!', 'danger');
    redirect(BASE_URL . '/admin/users.php');
}

// الحصول على بيانات المستخدم الحالي
$current_user = new User($db);
$current_user->id = $_SESSION['user_id'];
$current_user->readOne();

// معالجة نموذج تعديل المستخدم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // تعيين خصائص المستخدم
    $user->full_name = sanitizeInput($_POST['full_name']);
    $user->email = sanitizeInput($_POST['email']);
    
    // التحقق من صلاحية تغيير نوع الحساب
    if ($current_user->email === 'abd@example.com') {
        $user->role = sanitizeInput($_POST['role']);
    }
    
    // التحقق من تغيير كلمة المرور
    if (!empty($_POST['password']) && !empty($_POST['confirm_password'])) {
        // التحقق من تطابق كلمات المرور
        if ($_POST['password'] !== $_POST['confirm_password']) {
            displayMessage('كلمات المرور غير متطابقة!', 'danger');
        } else {
            $user->password = $_POST['password'];
        }
    }
    
    // محاولة تحديث المستخدم
    if ($user->update()) {
        // عرض رسالة نجاح
        displayMessage('تم تحديث المستخدم بنجاح!', 'success');
        redirect(BASE_URL . '/admin/users.php');
    } else {
        // عرض رسالة خطأ
        displayMessage('حدث خطأ أثناء تحديث المستخدم!', 'danger');
    }
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4">تعديل المستخدم</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">معلومات المستخدم</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'] . '?id=' . $user->id); ?>" method="post">
                    <div class="mb-3">
                        <label for="username" class="form-label">اسم المستخدم</label>
                        <input type="text" class="form-control" id="username" value="<?php echo $user->username; ?>" disabled>
                        <small class="text-muted">لا يمكن تغيير اسم المستخدم</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="full_name" class="form-label">الاسم الكامل</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo $user->full_name; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">البريد الإلكتروني</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $user->email; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">الدور</label>
                        <select class="form-select" id="role" name="role" required <?php echo ($current_user->email !== 'abd@example.com') ? 'disabled' : ''; ?>>
                            <option value="user" <?php echo ($user->role == 'user') ? 'selected' : ''; ?>>مستخدم عادي</option>
                            <option value="admin" <?php echo ($user->role == 'admin') ? 'selected' : ''; ?>>مسؤول</option>
                        </select>
                        <?php if ($current_user->email !== 'abd@example.com'): ?>
                            <small class="text-danger">فقط المستخدم ذو البريد الإلكتروني abd@example.com يمكنه تغيير نوع الحساب</small>
                            <input type="hidden" name="role" value="<?php echo $user->role; ?>">
                        <?php endif; ?>
                    </div>
                    
                    <hr>
                    
                    <h5 class="mb-3">تغيير كلمة المرور</h5>
                    <div class="mb-3">
                        <label for="password" class="form-label">كلمة المرور الجديدة</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="text-muted">اترك هذا الحقل فارغاً إذا كنت لا ترغب في تغيير كلمة المرور</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">تأكيد كلمة المرور</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                        <a href="<?php echo BASE_URL; ?>/admin/users.php" class="btn btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
