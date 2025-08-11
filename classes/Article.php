<?php
/**
 * فئة المقالات
 */
class Article {
    // خصائص قاعدة البيانات
    private $conn;
    private $table_name = "articles";

    // خصائص المقال
    public $id;
    public $title;
    public $content;
    public $image;
    public $user_id;
    public $category_id;
    public $status;
    public $views;
    public $created_at;
    public $updated_at;

    /**
     * دالة البناء
     * @param PDO $db
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * إنشاء مقال جديد
     * @return boolean
     */
    public function create() {
        // استعلام الإدراج
        $query = "INSERT INTO " . $this->table_name . "
                (title, content, image, user_id, category_id, status)
                VALUES
                (:title, :content, :image, :user_id, :category_id, :status)";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->content = htmlspecialchars(strip_tags($this->content));
        $this->image = htmlspecialchars(strip_tags($this->image));
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->status = htmlspecialchars(strip_tags($this->status));

        // ربط القيم
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":content", $this->content);
        $stmt->bindParam(":image", $this->image);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":status", $this->status);

        // تنفيذ الاستعلام
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    /**
     * قراءة جميع المقالات
     * @return PDOStatement
     */
    public function readAll($limit = null, $offset = 0, $category_id = null, $user_id = null, $status = null) {
        // استعلام القراءة
        $query = "SELECT a.*, u.username, u.full_name, c.name as category_name
                FROM " . $this->table_name . " a
                LEFT JOIN users u ON a.user_id = u.id
                LEFT JOIN categories c ON a.category_id = c.id
                WHERE 1=1";

        // إضافة شروط البحث
        if ($category_id) {
            $query .= " AND a.category_id = :category_id";
        }
        
        if ($user_id) {
            $query .= " AND a.user_id = :user_id";
        }
        
        if ($status) {
            $query .= " AND a.status = :status";
        }

        $query .= " ORDER BY a.created_at DESC";

        // إضافة حدود الصفحات
        if ($limit) {
            $query .= " LIMIT :offset, :limit";
        }

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // ربط القيم
        if ($category_id) {
            $stmt->bindParam(":category_id", $category_id);
        }
        
        if ($user_id) {
            $stmt->bindParam(":user_id", $user_id);
        }
        
        if ($status) {
            $stmt->bindParam(":status", $status);
        }

        if ($limit) {
            $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
            $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        }

        // تنفيذ الاستعلام
        $stmt->execute();

        return $stmt;
    }

    /**
     * قراءة مقال واحد
     * @return boolean
     */
    public function readOne() {
        // استعلام القراءة
        $query = "SELECT a.*, u.username, u.full_name, c.name as category_name
                FROM " . $this->table_name . " a
                LEFT JOIN users u ON a.user_id = u.id
                LEFT JOIN categories c ON a.category_id = c.id
                WHERE a.id = :id
                LIMIT 0,1";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // ربط القيم
        $stmt->bindParam(":id", $this->id);

        // تنفيذ الاستعلام
        $stmt->execute();

        // التحقق من وجود المقال
        if ($stmt->rowCount() > 0) {
            // الحصول على بيانات المقال
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // تعيين خصائص المقال
            $this->title = $row['title'];
            $this->content = $row['content'];
            $this->image = $row['image'];
            $this->user_id = $row['user_id'];
            $this->category_id = $row['category_id'];
            $this->status = $row['status'];
            $this->views = $row['views'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            $this->category_name = $row['category_name']; 
            $this->full_name = $row['full_name']; 



            return true;
        }

        return false;
    }

    /**
     * تحديث مقال
     * @return boolean
     */
    public function update() {
        // استعلام التحديث
        $query = "UPDATE " . $this->table_name . "
                SET
                    title = :title,
                    content = :content,
                    category_id = :category_id,
                    status = :status";

        // إذا تم تحديث الصورة
        if (!empty($this->image)) {
            $query .= ", image = :image";
        }

        $query .= " WHERE id = :id";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->content = htmlspecialchars(strip_tags($this->content));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // ربط القيم
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":content", $this->content);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id", $this->id);

        // إذا تم تحديث الصورة
        if (!empty($this->image)) {
            $this->image = htmlspecialchars(strip_tags($this->image));
            $stmt->bindParam(":image", $this->image);
        }

        // تنفيذ الاستعلام
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    /**
     * حذف مقال
     * @return boolean
     */
    public function delete() {
        // استعلام الحذف
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->id = htmlspecialchars(strip_tags($this->id));

        // ربط القيم
        $stmt->bindParam(":id", $this->id);

        // تنفيذ الاستعلام
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    /**
     * زيادة عدد المشاهدات
     * @return boolean
     */
    public function incrementViews() {
        // استعلام التحديث
        $query = "UPDATE " . $this->table_name . " SET views = views + 1 WHERE id = :id";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // ربط القيم
        $stmt->bindParam(":id", $this->id);

        // تنفيذ الاستعلام
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    /**
     * البحث عن المقالات
     * @param string $keywords
     * @return PDOStatement
     */
    public function search($keywords) {
        // استعلام البحث
        $query = "SELECT a.*, u.username, u.full_name, c.name as category_name
                FROM " . $this->table_name . " a
                LEFT JOIN users u ON a.user_id = u.id
                LEFT JOIN categories c ON a.category_id = c.id
                WHERE a.title LIKE :keywords OR a.content LIKE :keywords
                ORDER BY a.created_at DESC";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";

        // ربط القيم
        $stmt->bindParam(":keywords", $keywords);

        // تنفيذ الاستعلام
        $stmt->execute();

        return $stmt;
    }

    /**
     * الحصول على عدد المقالات
     * @return int
     */
    public function getCount($category_id = null, $user_id = null, $status = null) {
        // استعلام العدد
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE 1=1";

        // إضافة شروط البحث
        if ($category_id) {
            $query .= " AND category_id = :category_id";
        }
        
        if ($user_id) {
            $query .= " AND user_id = :user_id";
        }
        
        if ($status) {
            $query .= " AND status = :status";
        }

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // ربط القيم
        if ($category_id) {
            $stmt->bindParam(":category_id", $category_id);
        }
        
        if ($user_id) {
            $stmt->bindParam(":user_id", $user_id);
        }
        
        if ($status) {
            $stmt->bindParam(":status", $status);
        }

        // تنفيذ الاستعلام
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row['total'];
    }
}
?>
