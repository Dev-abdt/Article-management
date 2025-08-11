<?php
/**
 * صفحة تعديل المقال
 */
require_once '../includes/header.php';
require_once '../classes/Article.php';
require_once '../classes/Category.php';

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

// التحقق من صلاحية التعديل (المالك أو المسؤول)
if ($article->user_id != $_SESSION['user_id'] && !isAdmin()) {
    displayMessage('ليس لديك صلاحية لتعديل هذا المقال!', 'danger');
    redirect(BASE_URL . '/index.php');
}

// إنشاء كائن التصنيف
$category = new Category($db);
$categories = $category->readAll();

// معالجة نموذج تعديل المقال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // تعيين خصائص المقال
    $article->title = sanitizeInput($_POST['title']);
    $article->content = $_POST['content'];
    $article->category_id = sanitizeInput($_POST['category_id']);
    $article->status = sanitizeInput($_POST['status']);

    // التحقق من تحميل صورة جديدة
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
                // حذف الصورة القديمة إذا وجدت
                if (!empty($article->image) && file_exists($upload_dir . $article->image)) {
                    unlink($upload_dir . $article->image);
                }
                
                $article->image = $image_name;
            } else {
                displayMessage('حدث خطأ أثناء تحميل الصورة!', 'danger');
            }
        } else {
            displayMessage('نوع الملف غير مسموح به! يرجى تحميل صورة بصيغة JPG أو JPEG أو PNG أو GIF.', 'danger');
        }
    }

    // محاولة تحديث المقال
    if ($article->update()) {
        // عرض رسالة نجاح
        displayMessage('تم تحديث المقال بنجاح!', 'success');
        redirect(BASE_URL . '/articles/view.php?id=' . $article->id);
    } else {
        // عرض رسالة خطأ
        displayMessage('حدث خطأ أثناء تحديث المقال!', 'danger');
    }
}
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">تعديل المقال</h4>
            </div>
            <div class="card-body">
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'] . '?id=' . $article->id); ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">عنوان المقال</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo $article->title; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">محتوى المقال</label>
                        <textarea class="form-control" id="content" name="content" rows="10" required><?php echo $article->content; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">التصنيف</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <?php while ($row = $categories->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?php echo $row['id']; ?>" <?php echo ($article->category_id == $row['id']) ? 'selected' : ''; ?>>
                                    <?php echo $row['name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">صورة المقال</label>
                        <?php if (!empty($article->image)): ?>
                            <div class="mb-2">
                                <img src="<?php echo BASE_URL . '/uploads/' . $article->image; ?>" alt="صورة المقال" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="image" name="image">
                        <small class="text-muted">الصيغ المسموح بها: JPG, JPEG, PNG, GIF</small>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">حالة المقال</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="published" <?php echo ($article->status == 'published') ? 'selected' : ''; ?>>منشور</option>
                            <option value="draft" <?php echo ($article->status == 'draft') ? 'selected' : ''; ?>>مسودة</option>
                        </select>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">تحديث المقال</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
