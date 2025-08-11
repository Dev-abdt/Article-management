<?php
/**
 * صفحة عرض المقال
 */
require_once '../includes/header.php';
require_once '../classes/Article.php';
require_once '../classes/Category.php';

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

// زيادة عدد المشاهدات
$article->incrementViews();
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow mb-4">
            <div class="card-body">
                <h1 class="card-title mb-3"><?php echo $article->title; ?></h1>
                <div class="d-flex justify-content-between mb-3">
                    <div>
                        <span class="badge bg-primary"><?php echo $article->category_name; ?></span>

                        <span class="badge bg-secondary"><?php echo ($article->status == 'published') ? 'منشور' : 'مسودة'; ?></span>
                    </div>
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-eye"></i> <?php echo $article->views; ?> مشاهدة
                        </small>
                    </div>
                </div>
                
                <?php if (!empty($article->image)): ?>
                    <div class="text-center mb-4">
                        <img src="<?php echo BASE_URL . '/uploads/' . $article->image; ?>" alt="صورة المقال" class="img-fluid rounded">
                    </div>
                <?php endif; ?>
                
                <div class="article-content mb-4">
                    <?php echo nl2br($article->content); ?>
                </div>
                
                <div class="d-flex justify-content-between">
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-user"></i> بواسطة: <?php echo $article->full_name; ?>
                        </small>
                    </div>
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-calendar"></i> <?php echo $article->created_at; ?>
                        </small>
                    </div>
                </div>
            </div>
            
            <?php if (isLoggedIn() && ($article->user_id == $_SESSION['user_id'] || isAdmin())): ?>
                <div class="card-footer">
                    <div class="d-flex justify-content-end">
                        <a href="<?php echo BASE_URL; ?>/articles/edit.php?id=<?php echo $article->id; ?>" class="btn btn-primary btn-sm me-2">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <a href="<?php echo BASE_URL; ?>/articles/delete.php?id=<?php echo $article->id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا المقال؟');">
                            <i class="fas fa-trash"></i> حذف
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="d-grid">
            <a href="<?php echo BASE_URL; ?>/index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> العودة إلى الصفحة الرئيسية
            </a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
