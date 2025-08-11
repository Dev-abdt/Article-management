<?php
/**
 * صفحة إدارة المقالات (للأدمن)
 */
require_once '../includes/header.php';
require_once '../classes/Article.php';
require_once '../classes/Category.php';
require_once '../classes/User.php';

// التحقق من صلاحيات الأدمن
checkLogin();
checkAdmin();

// تحديد المعايير
$status = isset($_GET['status']) ? $_GET['status'] : null;
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$user_id = isset($_GET['user']) ? (int)$_GET['user'] : null;

// إنشاء كائن المقال
$article = new Article($db);
$articles = $article->readAll(null, 0, $category_id, $user_id, $status);

// إنشاء كائن التصنيف
$category = new Category($db);
$categories = $category->readAll();

// إنشاء كائن المستخدم
$user = new User($db);
$users = $user->readAll();
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4">إدارة المقالات</h1>
    </div>
</div>

<!-- فلاتر البحث -->
<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">فلترة المقالات</h5>
    </div>
    <div class="card-body">
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="get" class="row g-3">
            <div class="col-md-3">
                <label for="status" class="form-label">الحالة</label>
                <select class="form-select" id="status" name="status">
                    <option value="">جميع الحالات</option>
                    <option value="published" <?php echo ($status == 'published') ? 'selected' : ''; ?>>منشور</option>
                    <option value="draft" <?php echo ($status == 'draft') ? 'selected' : ''; ?>>مسودة</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="category" class="form-label">التصنيف</label>
                <select class="form-select" id="category" name="category">
                    <option value="">جميع التصنيفات</option>
                    <?php while ($cat = $categories->fetch(PDO::FETCH_ASSOC)): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($category_id == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo $cat['name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="user" class="form-label">الكاتب</label>
                <select class="form-select" id="user" name="user">
                    <option value="">جميع الكتاب</option>
                    <?php while ($u = $users->fetch(PDO::FETCH_ASSOC)): ?>
                        <option value="<?php echo $u['id']; ?>" <?php echo ($user_id == $u['id']) ? 'selected' : ''; ?>>
                            <?php echo $u['full_name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="d-grid w-100">
                    <button type="submit" class="btn btn-primary">تطبيق الفلتر</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- قائمة المقالات -->
<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">قائمة المقالات</h5>
        <a href="<?php echo BASE_URL; ?>/articles/create.php" class="btn btn-light btn-sm">
            <i class="fas fa-plus-circle"></i> إضافة مقال جديد
        </a>
    </div>
    <div class="card-body">
        <?php if ($articles->rowCount() > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>العنوان</th>
                            <th>الكاتب</th>
                            <th>التصنيف</th>
                            <th>الحالة</th>
                            <th>المشاهدات</th>
                            <th>تاريخ النشر</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $articles->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/articles/view.php?id=<?php echo $row['id']; ?>">
                                        <?php echo mb_substr($row['title'], 0, 30, 'UTF-8'); ?>...
                                    </a>
                                </td>
                                <td><?php echo $row['full_name']; ?></td>
                                <td><?php echo $row['category_name']; ?></td>
                                <td>
                                    <?php if ($row['status'] == 'published'): ?>
                                        <span class="badge bg-success">منشور</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">مسودة</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $row['views']; ?></td>
                                <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/articles/view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> عرض
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>/articles/edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> تعديل
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>/articles/delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger delete-btn" onclick="return confirm('هل أنت متأكد من حذف هذا المقال؟');">
                                        <i class="fas fa-trash"></i> حذف
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                لا توجد مقالات متطابقة مع معايير البحث.
            </div>
        <?php endif; ?>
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
