<?php
/**
 * لوحة تحكم الأدمن
 */
require_once '../includes/header.php';
require_once '../classes/User.php';
require_once '../classes/Article.php';
require_once '../classes/Category.php';

// التحقق من صلاحيات الأدمن
checkLogin();
checkAdmin();

// إنشاء كائنات
$user = new User($db);
$article = new Article($db);
$category = new Category($db);

// الحصول على الإحصائيات
$total_users = $user->readAll()->rowCount();
$total_articles = $article->getCount();
$total_published = $article->getCount(null, null, 'published');
$total_drafts = $article->getCount(null, null, 'draft');

// الحصول على آخر المستخدمين
$latest_users = $user->readAll();

// الحصول على آخر المقالات
$latest_articles = $article->readAll(5);
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4">لوحة تحكم الأدمن</h1>
    </div>
</div>

<!-- بطاقات الإحصائيات -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">المستخدمين</h5>
                        <h2 class="mb-0"><?php echo $total_users; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-users fa-3x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-primary-dark">
                <a href="<?php echo BASE_URL; ?>/admin/users.php" class="text-white text-decoration-none">
                    إدارة المستخدمين <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">المقالات</h5>
                        <h2 class="mb-0"><?php echo $total_articles; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-newspaper fa-3x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-success-dark">
                <a href="<?php echo BASE_URL; ?>/admin/articles.php" class="text-white text-decoration-none">
                    إدارة المقالات <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">المنشورة</h5>
                        <h2 class="mb-0"><?php echo $total_published; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-check-circle fa-3x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-info-dark">
                <a href="<?php echo BASE_URL; ?>/admin/articles.php?status=published" class="text-white text-decoration-none">
                    عرض المنشورة <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">المسودات</h5>
                        <h2 class="mb-0"><?php echo $total_drafts; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-edit fa-3x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-warning-dark">
                <a href="<?php echo BASE_URL; ?>/admin/articles.php?status=draft" class="text-white text-decoration-none">
                    عرض المسودات <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- آخر المستخدمين -->
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">آخر المستخدمين</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>اسم المستخدم</th>
                                <th>الدور</th>
                                <th>تاريخ التسجيل</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count = 0;
                            while ($row = $latest_users->fetch(PDO::FETCH_ASSOC)) {
                                if ($count >= 5) break;
                                $count++;
                            ?>
                                <tr>
                                    <td><?php echo $row['full_name']; ?></td>
                                    <td><?php echo $row['username']; ?></td>
                                    <td>
                                        <?php if ($row['role'] == 'admin'): ?>
                                            <span class="badge bg-danger">مسؤول</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">مستخدم</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-grid">
                    <a href="<?php echo BASE_URL; ?>/admin/users.php" class="btn btn-primary">
                        عرض جميع المستخدمين
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- آخر المقالات -->
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">آخر المقالات</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>العنوان</th>
                                <th>الكاتب</th>
                                <th>الحالة</th>
                                <th>المشاهدات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $latest_articles->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>/articles/view.php?id=<?php echo $row['id']; ?>">
                                            <?php echo mb_substr($row['title'], 0, 30, 'UTF-8'); ?>...
                                        </a>
                                    </td>
                                    <td><?php echo $row['username']; ?></td>
                                    <td>
                                        <?php if ($row['status'] == 'published'): ?>
                                            <span class="badge bg-success">منشور</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">مسودة</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $row['views']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-grid">
                    <a href="<?php echo BASE_URL; ?>/admin/articles.php" class="btn btn-success">
                        عرض جميع المقالات
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- روابط سريعة -->
<div class="row">
    <div class="col-md-12">
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">روابط سريعة</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="d-grid">
                            <a href="<?php echo BASE_URL; ?>/articles/create.php" class="btn btn-outline-primary mb-2">
                                <i class="fas fa-plus-circle"></i> إضافة مقال جديد
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-grid">
                            <a href="<?php echo BASE_URL; ?>/admin/categories.php" class="btn btn-outline-success mb-2">
                                <i class="fas fa-tags"></i> إدارة التصنيفات
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-grid">
                            <a href="<?php echo BASE_URL; ?>/admin/users.php" class="btn btn-outline-info mb-2">
                                <i class="fas fa-users"></i> إدارة المستخدمين
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-grid">
                            <a href="<?php echo BASE_URL; ?>/index.php" class="btn btn-outline-secondary mb-2">
                                <i class="fas fa-home"></i> الصفحة الرئيسية
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
