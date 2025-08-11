<?php
/**
 * الصفحة الرئيسية
 */
require_once 'includes/header.php';
require_once 'classes/Article.php';
require_once 'classes/Category.php';

// تحديد رقم الصفحة الحالية
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);
$items_per_page = ITEMS_PER_PAGE;
$offset = ($page - 1) * $items_per_page;

// تحديد التصنيف المطلوب (إن وجد)
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;

// إنشاء كائن المقال
$article = new Article($db);

// الحصول على إجمالي عدد المقالات
$total_articles = $article->getCount($category_id, null, 'published');

// حساب عدد الصفحات
$total_pages = ceil($total_articles / $items_per_page);

// الحصول على المقالات
$articles = $article->readAll($items_per_page, $offset, $category_id, null, 'published');

// إنشاء كائن التصنيف
$category = new Category($db);
$categories = $category->readAll();
?>

<div class="row">
    <!-- القائمة الجانبية -->
    <div class="col-md-3">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">التصنيفات</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <a href="<?php echo BASE_URL; ?>/index.php" class="text-decoration-none">جميع المقالات</a>
                    </li>
                    <?php while ($cat = $categories->fetch(PDO::FETCH_ASSOC)): ?>
                        <li class="list-group-item">
                            <a href="<?php echo BASE_URL; ?>/index.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none">
                                <?php echo $cat['name']; ?>
                            </a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>

        <?php if (isLoggedIn()): ?>
            <div class="card shadow mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">روابط سريعة</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?php echo BASE_URL; ?>/articles/create.php" class="btn btn-outline-primary">
                            <i class="fas fa-plus-circle"></i> إضافة مقال جديد
                        </a>
                        <?php if (isAdmin()): ?>
                            <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="btn btn-outline-secondary">
                                <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- المحتوى الرئيسي -->
    <div class="col-md-9">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <?php if ($category_id): ?>
                        <?php 
                            $cat_obj = new Category($db);
                            $cat_obj->id = $category_id;
                            $cat_obj->readOne();
                            echo 'مقالات تصنيف: ' . $cat_obj->name;
                        ?>
                    <?php else: ?>
                        أحدث المقالات
                    <?php endif; ?>
                </h4>
            </div>
            <div class="card-body">
                <?php if ($articles->rowCount() > 0): ?>
                    <?php while ($row = $articles->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="article-item mb-4 pb-4 border-bottom">
                            <div class="row">
                                <?php if (!empty($row['image'])): ?>
                                    <div class="col-md-3">
                                        <img src="<?php echo BASE_URL; ?>/uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>" class="img-fluid rounded">
                                    </div>
                                    <div class="col-md-9">
                                <?php else: ?>
                                    <div class="col-md-12">
                                <?php endif; ?>
                                        <h3 class="mb-2">
                                            <a href="<?php echo BASE_URL; ?>/articles/view.php?id=<?php echo $row['id']; ?>" class="text-decoration-none">
                                                <?php echo $row['title']; ?>
                                            </a>
                                        </h3>
                                        <div class="mb-2">
                                            <span class="badge bg-primary"><?php echo $row['category_name']; ?></span>
                                            <small class="text-muted ms-2">
                                                <i class="fas fa-user"></i> <?php echo $row['full_name']; ?>
                                            </small>
                                            <small class="text-muted ms-2">
                                                <i class="fas fa-calendar"></i> <?php echo date('Y-m-d', strtotime($row['created_at'])); ?>
                                            </small>
                                            <small class="text-muted ms-2">
                                                <i class="fas fa-eye"></i> <?php echo $row['views']; ?> مشاهدة
                                            </small>
                                        </div>
                                        <p class="text-muted">
                                            <?php echo mb_substr(strip_tags($row['content']), 0, 200, 'UTF-8'); ?>...
                                        </p>
                                        <a href="<?php echo BASE_URL; ?>/articles/view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            قراءة المزيد <i class="fas fa-arrow-left"></i>
                                        </a>
                                    </div>
                            </div>
                        </div>
                    <?php endwhile; ?>

                    <!-- ترقيم الصفحات -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo BASE_URL; ?>/index.php?page=<?php echo $page - 1; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?>">
                                            السابق
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                        <a class="page-link" href="<?php echo BASE_URL; ?>/index.php?page=<?php echo $i; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo BASE_URL; ?>/index.php?page=<?php echo $page + 1; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?>">
                                            التالي
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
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
