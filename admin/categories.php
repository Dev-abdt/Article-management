<?php
/**
 * صفحة إدارة التصنيفات (للأدمن)
 */
require_once '../includes/header.php';
require_once '../classes/Category.php';

// التحقق من صلاحيات الأدمن
checkLogin();
checkAdmin();

// إنشاء كائن التصنيف
$category = new Category($db);
$categories = $category->readAll();

// معالجة نموذج إضافة تصنيف جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $category->name = sanitizeInput($_POST['name']);
    $category->description = sanitizeInput($_POST['description']);
    
    if ($category->create()) {
        displayMessage('تم إضافة التصنيف بنجاح!', 'success');
        redirect(BASE_URL . '/admin/categories.php');
    } else {
        displayMessage('حدث خطأ أثناء إضافة التصنيف!', 'danger');
    }
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4">إدارة التصنيفات</h1>
    </div>
</div>

<div class="row">
    <!-- إضافة تصنيف جديد -->
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">إضافة تصنيف جديد</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                    <div class="mb-3">
                        <label for="name" class="form-label">اسم التصنيف</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">وصف التصنيف</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="add_category" class="btn btn-primary">إضافة التصنيف</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- قائمة التصنيفات -->
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">قائمة التصنيفات</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم التصنيف</th>
                                <th>الوصف</th>
                                <th>تاريخ الإنشاء</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $categories->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo mb_substr($row['description'], 0, 50, 'UTF-8'); ?></td>
                                    <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>/admin/edit_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> تعديل
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>/admin/delete_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger delete-btn" onclick="return confirm('هل أنت متأكد من حذف هذا التصنيف؟ سيتم حذف جميع المقالات المرتبطة به!');">
                                            <i class="fas fa-trash"></i> حذف
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> العودة إلى لوحة التحكم
            </a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
