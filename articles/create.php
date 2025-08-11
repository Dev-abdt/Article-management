<?php
/**
 * صفحة إنشاء مقال جديد
 */
require_once '../includes/header.php';
require_once '../classes/Article.php';
require_once '../classes/Category.php';

// التحقق من تسجيل الدخول
checkLogin();

// إنشاء كائن التصنيف
$category = new Category($db);
$categories = $category->readAll();

// معالجة نموذج إنشاء المقال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // إنشاء كائن المقال
    $article = new Article($db);

    // التحقق من تحميل الصورة
    $image_name = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = UPLOADS_PATH . '/';
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $image_name;
        
        // التحقق من نوع الملف
        $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
        
        if (in_array($image_file_type, $allowed_types)) {
            // نقل الملف المؤقت إلى المجلد المحدد
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_name = $image_name;
            } else {
                displayMessage('حدث خطأ أثناء تحميل الصورة!', 'danger');
                $image_name = "";
            }
        } else {
            displayMessage('نوع الملف غير مسموح به! يرجى تحميل صورة بصيغة JPG أو JPEG أو PNG أو GIF.', 'danger');
            $image_name = "";
        }
    }

    // تعيين خصائص المقال
    $article->title = sanitizeInput($_POST['title']);
    $article->content = $_POST['content'];
    $article->image = $image_name;
    $article->user_id = $_SESSION['user_id'];
    $article->category_id = sanitizeInput($_POST['category_id']);
    $article->status = sanitizeInput($_POST['status']);

    // محاولة إنشاء المقال
    if ($article->create()) {
        // عرض رسالة نجاح
        displayMessage('تم إنشاء المقال بنجاح!', 'success');
        redirect(BASE_URL . '/index.php');
    } else {
        // عرض رسالة خطأ
        displayMessage('حدث خطأ أثناء إنشاء المقال!', 'danger');
    }
}
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">إنشاء مقال جديد</h4>
            </div>
            <div class="card-body">
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">عنوان المقال</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">محتوى المقال</label>
                        <textarea class="form-control" id="content" name="content" rows="10" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">التصنيف</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">اختر التصنيف</option>
                            <?php while ($row = $categories->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">صورة المقال</label>
                        <input type="file" class="form-control" id="image" name="image">
                        <small class="text-muted">الصيغ المسموح بها: JPG, JPEG, PNG, GIF</small>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">حالة المقال</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="published">منشور</option>
                            <option value="draft">مسودة</option>
                        </select>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">إنشاء المقال</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
