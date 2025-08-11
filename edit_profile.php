<?php
/**
 * صفحة تعديل الملف الشخصي
 */
require_once 'includes/header.php';

// التحقق من تسجيل الدخول
checkLogin();

// إنشاء كائن المستخدم
$user = new User($db);
$user->id = $_SESSION['user_id'];
$user->readOne();

// معالجة نموذج تعديل الملف الشخصي
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // تعيين خصائص المستخدم
    $user->full_name = sanitizeInput($_POST['full_name']);
    $user->email = sanitizeInput($_POST['email']);
    $user->bio = sanitizeInput($_POST['bio']);
    
    // التحقق من تغيير كلمة المرور
    if (!empty($_POST['password']) && !empty($_POST['confirm_password'])) {
        // التحقق من تطابق كلمات المرور
        if ($_POST['password'] !== $_POST['confirm_password']) {
            displayMessage('كلمات المرور غير متطابقة!', 'danger');
        } else {
            $user->password = $_POST['password'];
        }
    }
    
    // التحقق من تحميل صورة جديدة
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = UPLOADS_PATH . '/';
        $image_name = time() . '_' . basename($_FILES['profile_image']['name']);
        $target_file = $upload_dir . $image_name;
        
        // التحقق من نوع الملف
        $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
        
        if (in_array($image_file_type, $allowed_types)) {
            // نقل الملف المؤقت إلى المجلد المحدد
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
                // حذف الصورة القديمة إذا وجدت
                if (!empty($user->profile_image) && file_exists($upload_dir . $user->profile_image)) {
                    unlink($upload_dir . $user->profile_image);
                }
                
                $user->profile_image = $image_name;
            } else {
                displayMessage('حدث خطأ أثناء تحميل الصورة!', 'danger');
            }
        } else {
            displayMessage('نوع الملف غير مسموح به! يرجى تحميل صورة بصيغة JPG أو JPEG أو PNG أو GIF.', 'danger');
        }
    }
    
    // محاولة تحديث المستخدم
    if ($user->update()) {
        // عرض رسالة نجاح
        displayMessage('تم تحديث الملف الشخصي بنجاح!', 'success');
        redirect(BASE_URL . '/profile.php');
    } else {
        // عرض رسالة خطأ
        displayMessage('حدث خطأ أثناء تحديث الملف الشخصي!', 'danger');
    }
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4">تعديل الملف الشخصي</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">معلومات الملف الشخصي</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3 text-center">
                        <?php if (!empty($user->profile_image)): ?>
                            <img src="<?php echo BASE_URL; ?>/uploads/<?php echo $user->profile_image; ?>" alt="<?php echo $user->full_name; ?>" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;" id="image-preview">
                        <?php else: ?>
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 150px; height: 150px;" id="image-placeholder">
                                <i class="fas fa-user fa-5x text-secondary"></i>
                            </div>
                            <img src="" alt="" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover; display: none;" id="image-preview">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="profile_image" class="form-label">صورة الملف الشخصي</label>
                            <input type="file" class="form-control" id="profile_image" name="profile_image">
                            <small class="text-muted">الصيغ المسموح بها: JPG, JPEG, PNG, GIF</small>
                        </div>
                    </div>
                    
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
                        <label for="bio" class="form-label">نبذة شخصية</label>
                        <textarea class="form-control" id="bio" name="bio" rows="3"><?php echo $user->bio; ?></textarea>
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
                        <a href="<?php echo BASE_URL; ?>/profile.php" class="btn btn-secondary">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
