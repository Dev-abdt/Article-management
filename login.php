<?php
/**
 * صفحة تسجيل الدخول
 */
require_once 'includes/header.php';

if (isLoggedIn()) {
    redirect(BASE_URL . '/index.php');
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            displayMessage('يرجى ملء جميع الحقول.', 'danger');
        } else {
            $user = new User($db);
            $user->username = $username;
            $user->password = $password;

            if ($user->login()) {
                $_SESSION['user_id'] = $user->id;
                $_SESSION['username'] = $user->username;
                $_SESSION['user_role'] = $user->role;
                $_SESSION['full_name'] = $user->full_name;

                displayMessage('تم تسجيل الدخول بنجاح!', 'success');

                redirect($user->role === 'admin' ? BASE_URL . '/admin/dashboard.php' : BASE_URL . '/index.php');
            } else {
                displayMessage('اسم المستخدم أو كلمة المرور غير صحيحة!', 'danger');
            }
        }
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    displayMessage('حدث خطأ في الاتصال بقاعدة البيانات.', 'danger');
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    displayMessage('حدث خطأ غير متوقع. يرجى المحاولة لاحقًا.', 'danger');
}
?>

<!-- واجهة تسجيل الدخول -->
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">تسجيل الدخول</h4>
            </div>
            <div class="card-body">
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate id="loginForm">
                    <div class="mb-3">
                        <label for="username" class="form-label">اسم المستخدم</label>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?php echo htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES); ?>">
                        <div class="error-message" id="usernameError">يرجى إدخال اسم المستخدم.</div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">كلمة المرور</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <div class="error-message" id="passwordError">يرجى إدخال كلمة المرور.</div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center">
                <p class="mb-0">ليس لديك حساب؟ <a href="<?php echo BASE_URL; ?>/register.php">سجل الآن</a></p>
            </div>
        </div>
    </div>
</div>

<!-- تنسيق الأخطاء -->
<style>
    .input-error {
        border: 2px solid #dc3545 !important;
        background-color: #fff0f0;
        border-radius: 5px;
    }

    .error-message {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 4px;
        display: none;
    }

    .error-message.visible {
        display: block;
    }
</style>

<!-- JavaScript للتحقق الفوري -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('loginForm');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    const usernameError = document.getElementById('usernameError');
    const passwordError = document.getElementById('passwordError');

    function validateField(input, errorElement) {
        if (input.value.trim() === '') {
            input.classList.add('input-error');
            errorElement.classList.add('visible');
            return false;
        } else {
            input.classList.remove('input-error');
            errorElement.classList.remove('visible');
            return true;
        }
    }

    form.addEventListener('submit', function (e) {
        let validUsername = validateField(usernameInput, usernameError);
        let validPassword = validateField(passwordInput, passwordError);

        if (!validUsername || !validPassword) {
            e.preventDefault();
        }
    });

    usernameInput.addEventListener('input', () => validateField(usernameInput, usernameError));
    passwordInput.addEventListener('input', () => validateField(passwordInput, passwordError));
});
</script>

<?php require_once 'includes/footer.php'; ?>
