<?php
/**
 * فئة التصنيفات
 */
class Category {
    // خصائص قاعدة البيانات
    private $conn;
    private $table_name = "categories";

    // خصائص التصنيف
    public $id;
    public $name;
    public $description;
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
     * قراءة جميع التصنيفات
     * @return PDOStatement
     */
    public function readAll() {
        // استعلام القراءة
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY name ASC";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنفيذ الاستعلام
        $stmt->execute();

        return $stmt;
    }

    /**
     * قراءة تصنيف واحد
     * @return boolean
     */
    public function readOne() {
        // استعلام القراءة
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // ربط القيم
        $stmt->bindParam(":id", $this->id);

        // تنفيذ الاستعلام
        $stmt->execute();

        // التحقق من وجود التصنيف
        if ($stmt->rowCount() > 0) {
            // الحصول على بيانات التصنيف
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // تعيين خصائص التصنيف
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];

            return true;
        }

        return false;
    }

    /**
     * إنشاء تصنيف جديد
     * @return boolean
     */
    public function create() {
        // استعلام الإدراج
        $query = "INSERT INTO " . $this->table_name . " (name, description) VALUES (:name, :description)";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));

        // ربط القيم
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);

        // تنفيذ الاستعلام
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    /**
     * تحديث تصنيف
     * @return boolean
     */
    public function update() {
        // استعلام التحديث
        $query = "UPDATE " . $this->table_name . " SET name = :name, description = :description WHERE id = :id";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // ربط القيم
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":id", $this->id);

        // تنفيذ الاستعلام
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    /**
     * حذف تصنيف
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
}
?>
