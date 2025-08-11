<?php
/**
 * صفحة الملف الشخصي للمستخدم
 */
require_once 'includes/header.php';
require_once 'classes/Article.php';

// التحقق من تسجيل الدخول
checkLogin();

// إنشاء كائن المستخدم
$user = new User($db);
$user->id = $_SESSION['user_id'];
$user->readOne();

// إنشاء كائن المقال
$article = new Article($db);

// الحصول على إحصائيات المقالات
$total_articles = $article->getCount(null, $user->id);
$total_published = $article->getCount(null, $user->id, 'published');
$total_drafts = $article->getCount(null, $user->id, 'draft');

// تحديد نوع المقالات المطلوب عرضها
$status = isset($_GET['status']) ? $_GET['status'] : null;

// الحصول على المقالات
$articles = $article->readAll(null, 0, null, $user->id, $status);
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4">الملف الشخصي</h1>
    </div>
</div>

<div class="row">
    <!-- معلومات المستخدم -->
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">معلومات المستخدم</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <?php if (!empty($user->profile_image)): ?>
                        <img src="<?php echo BASE_URL; ?>/uploads/<?php echo $user->profile_image; ?>" alt="<?php echo $user->full_name; ?>" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 150px; height: 150px;">
                            <i class="fas fa-user fa-5x text-secondary"></i>
                        </div>
                    <?php endif; ?>
                    <h4><?php echo $user->full_name; ?></h4>
                    <p class="text-muted">@<?php echo $user->username; ?></p>
                </div>
                
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        البريد الإلكتروني
                        <span><?php echo $user->email; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        الدور
                        <span class="badge <?php echo ($user->role == 'admin') ? 'bg-danger' : 'bg-secondary'; ?>">
                            <?php echo ($user->role == 'admin') ? 'مسؤول' : 'مستخدم'; ?>
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        تاريخ التسجيل
                        <span><?php echo date('Y-m-d', strtotime($user->created_at)); ?></span>
                    </li>
                </ul>
                
                <div class="d-grid gap-2 mt-3">
                    <a href="<?php echo BASE_URL; ?>/edit_profile.php" class="btn btn-primary">
                        <i class="fas fa-edit"></i> تعديل الملف الشخصي
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- إحصائيات المقالات -->
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">إحصائيات المقالات</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-light mb-3">
                            <div class="card-body text-center">
                                <h1 class="display-4"><?php echo $total_articles; ?></h1>
                                <p class="mb-0">إجمالي المقالات</p>
                            </div>
                            <div class="card-footer bg-white">
                                <a href="<?php echo BASE_URL; ?>/profile.php" class="text-decoration-none d-block text-center">
                                    عرض الكل
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light mb-3">
                            <div class="card-body text-center">
                                <h1 class="display-4"><?php echo $total_published; ?></h1>
                                <p class="mb-0">المقالات المنشورة</p>
                            </div>
                            <div class="card-footer bg-white">
                                <a href="<?php echo BASE_URL; ?>/profile.php?status=published" class="text-decoration-none d-block text-center">
                                    عرض المنشورة
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light mb-3">
                            <div class="card-body text-center">
                                <h1 class="display-4"><?php echo $total_drafts; ?></h1>
                                <p class="mb-0">المسودات</p>
                            </div>
                            <div class="card-footer bg-white">
                                <a href="<?php echo BASE_URL; ?>/profile.php?status=draft" class="text-decoration-none d-block text-center">
                                    عرض المسودات
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- قائمة المقالات -->
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <?php if ($status == 'published'): ?>
                        المقالات المنشورة
                    <?php elseif ($status == 'draft'): ?>
                        المسودات
                    <?php else: ?>
                        جميع المقالات
                    <?php endif; ?>
                </h5>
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
                                    <th>العنوان</th>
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
                                        <td>
                                            <a href="<?php echo BASE_URL; ?>/articles/view.php?id=<?php echo $row['id']; ?>">
                                                <?php echo mb_substr($row['title'], 0, 30, 'UTF-8'); ?>...
                                            </a>
                                        </td>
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
                                            <?php if ($row['status'] == 'draft'): ?>
                                                <a href="<?php echo BASE_URL; ?>/articles/publish.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('هل أنت متأكد من نشر هذا المقال؟');">
                                                    <i class="fas fa-check-circle"></i> نشر
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        لا توجد مقالات متاحة حالياً.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
