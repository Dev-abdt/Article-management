<?php
/**
 * صفحة إدارة المستخدمين (للأدمن)
 */
require_once '../includes/header.php';
require_once '../classes/User.php';

// التحقق من صلاحيات الأدمن
checkLogin();
checkAdmin();

// إنشاء كائن المستخدم
$user = new User($db);
$users = $user->readAll();
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4">إدارة المستخدمين</h1>
    </div>
</div>

<!-- قائمة المستخدمين -->
<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">قائمة المستخدمين</h5>
    </div>
    <div class="card-body">
        <?php if ($users->rowCount() > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المستخدم</th>
                            <th>الاسم الكامل</th>
                            <th>البريد الإلكتروني</th>
                            <th>الدور</th>
                            <th>تاريخ التسجيل</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $users->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td><?php echo $row['full_name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td>
                                    <?php if ($row['role'] == 'admin'): ?>
                                        <span class="badge bg-danger">مسؤول</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">مستخدم</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/admin/edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> تعديل
                                    </a>
                                    <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                        <a href="<?php echo BASE_URL; ?>/admin/delete_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger delete-btn" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">
                                            <i class="fas fa-trash"></i> حذف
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
                لا يوجد مستخدمين متاحين حالياً.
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
