<?php
/**
 * صفحة التسجيل
 */
require_once 'includes/header.php';

// التحقق من حالة تسجيل الدخول
if (isLoggedIn()) {
    redirect(BASE_URL . '/index.php');
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // الحصول على البيانات
        $username = sanitizeInput($_POST['username'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $full_name = sanitizeInput($_POST['full_name'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // إنشاء كائن المستخدم
        $user = new User($db);
        $user->username = $username;
        $user->email = $email;
        $user->full_name = $full_name;
        $user->password = $password;
        $user->role = 'user';

        // التحقق من الحقول
        if (empty($username) || empty($email) || empty($full_name) || empty($password) || empty($confirm_password)) {
            displayMessage('جميع الحقول مطلوبة.', 'danger');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            displayMessage('البريد الإلكتروني غير صالح.', 'danger');
        } elseif ($password !== $confirm_password) {
            displayMessage('كلمتا المرور غير متطابقتين.', 'danger');
        } elseif ($user->usernameExists()) {
            displayMessage('اسم المستخدم مستخدم بالفعل.', 'danger');
        } elseif ($user->emailExists()) {
            displayMessage('البريد الإلكتروني مستخدم بالفعل.', 'danger');
        } elseif ($user->register()) {
            displayMessage('تم التسجيل بنجاح! يمكنك الآن تسجيل الدخول.', 'success');
            redirect(BASE_URL . '/login.php');
        } else {
            displayMessage('حدث خطأ أثناء عملية التسجيل. حاول لاحقًا.', 'danger');
        }
    }
} catch (PDOException $e) {
    error_log("Database error during registration: " . $e->getMessage());
    displayMessage('خطأ في الاتصال بقاعدة البيانات.', 'danger');
} catch (Exception $e) {
    error_log("General error during registration: " . $e->getMessage());
    displayMessage('حدث خطأ غير متوقع. يرجى المحاولة لاحقًا.', 'danger');
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">إنشاء حساب جديد</h4>
            </div>
            <div class="card-body">
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate>
                    <div class="mb-3">
                        <label for="username" class="form-label">اسم المستخدم</label>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?php echo htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES); ?>" required>
                        <div class="text-danger small mt-1" id="usernameError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">البريد الإلكتروني</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES); ?>" required>
                        <div class="text-danger small mt-1" id="emailError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="full_name" class="form-label">الاسم الكامل</label>
                        <input type="text" class="form-control" id="full_name" name="full_name"
                               value="<?php echo htmlspecialchars($_POST['full_name'] ?? '', ENT_QUOTES); ?>" required>
                        <div class="text-danger small mt-1" id="fullNameError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">كلمة المرور</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <div class="text-danger small mt-1" id="passwordError"></div>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">تأكيد كلمة المرور</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        <div class="text-danger small mt-1" id="confirmPasswordError"></div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">تسجيل</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center">
                <p class="mb-0">لديك حساب بالفعل؟ <a href="<?php echo BASE_URL; ?>/login.php">تسجيل الدخول</a></p>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript للتحقق من صحة النموذج -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const username = document.getElementById('username');
    const email = document.getElementById('email');
    const fullName = document.getElementById('full_name');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');

    const errors = {
        username: document.getElementById('usernameError'),
        email: document.getElementById('emailError'),
        fullName: document.getElementById('fullNameError'),
        password: document.getElementById('passwordError'),
        confirmPassword: document.getElementById('confirmPasswordError')
    };

    form.addEventListener('submit', function (e) {
        let hasError = false;

        // تفريغ الأخطاء السابقة
        for (let key in errors) {
            errors[key].textContent = '';
        }

        if (username.value.trim() === '') {
            errors.username.textContent = 'اسم المستخدم مطلوب.';
            hasError = true;
        }

        if (email.value.trim() === '') {
            errors.email.textContent = 'البريد الإلكتروني مطلوب.';
            hasError = true;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            errors.email.textContent = 'صيغة البريد غير صحيحة.';
            hasError = true;
        }

        if (fullName.value.trim() === '') {
            errors.fullName.textContent = 'الاسم الكامل مطلوب.';
            hasError = true;
        }

        if (password.value.trim() === '') {
            errors.password.textContent = 'كلمة المرور مطلوبة.';
            hasError = true;
        }

        if (confirmPassword.value.trim() === '') {
            errors.confirmPassword.textContent = 'تأكيد كلمة المرور مطلوب.';
            hasError = true;
        } else if (password.value !== confirmPassword.value) {
            errors.confirmPassword.textContent = 'كلمتا المرور غير متطابقتين.';
            hasError = true;
        }

        if (hasError) {
            e.preventDefault(); // إيقاف الإرسال
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
