<?php
/**
 * فئة المستخدم
 */
class User {
    // خصائص قاعدة البيانات
    private $conn;
    private $table_name = "users";

    // خصائص المستخدم
    public $id;
    public $username;
    public $password;
    public $email;
    public $full_name;
    public $role;
    public $profile_image;
    public $bio;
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
     * تسجيل مستخدم جديد
     * @return boolean
     */
    public function register() {
        // التحقق من وجود المستخدم
        if ($this->usernameExists() || $this->emailExists()) {
            return false;
        }

        // استعلام الإدراج
        $query = "INSERT INTO " . $this->table_name . "
                (username, password, email, full_name, role)
                VALUES
                (:username, :password, :email, :full_name, :role)";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->full_name = htmlspecialchars(strip_tags($this->full_name));
        
        // تشفير كلمة المرور
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);

        // ربط القيم
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":full_name", $this->full_name);
        $stmt->bindParam(":role", $this->role);

        // تنفيذ الاستعلام
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    /**
     * تسجيل الدخول
     * @return boolean
     */
    public function login() {
        // استعلام للتحقق من وجود المستخدم
        $query = "SELECT id, username, password, email, full_name, role
                FROM " . $this->table_name . "
                WHERE username = :username
                LIMIT 0,1";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->username = htmlspecialchars(strip_tags($this->username));

        // ربط القيم
        $stmt->bindParam(":username", $this->username);

        // تنفيذ الاستعلام
        $stmt->execute();

        // التحقق من وجود المستخدم
        if ($stmt->rowCount() > 0) {
            // الحصول على بيانات المستخدم
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // التحقق من كلمة المرور
            if (password_verify($this->password, $row['password'])) {
                // تعيين خصائص المستخدم
                $this->id = $row['id'];
                $this->email = $row['email'];
                $this->full_name = $row['full_name'];
                $this->role = $row['role'];

                return true;
            }
        }

        return false;
    }

    /**
     * التحقق من وجود اسم المستخدم
     * @return boolean
     */
    public function usernameExists() {
        // استعلام للتحقق من وجود اسم المستخدم
        $query = "SELECT id FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->username = htmlspecialchars(strip_tags($this->username));

        // ربط القيم
        $stmt->bindParam(":username", $this->username);

        // تنفيذ الاستعلام
        $stmt->execute();

        // التحقق من وجود المستخدم
        if ($stmt->rowCount() > 0) {
            return true;
        }

        return false;
    }

    /**
     * التحقق من وجود البريد الإلكتروني
     * @return boolean
     */
    public function emailExists() {
        // استعلام للتحقق من وجود البريد الإلكتروني
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email LIMIT 0,1";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->email = htmlspecialchars(strip_tags($this->email));

        // ربط القيم
        $stmt->bindParam(":email", $this->email);

        // تنفيذ الاستعلام
        $stmt->execute();

        // التحقق من وجود البريد الإلكتروني
        if ($stmt->rowCount() > 0) {
            return true;
        }

        return false;
    }

    /**
     * الحصول على معلومات المستخدم بواسطة المعرف
     * @return boolean
     */
    public function readOne() {
        // استعلام للحصول على معلومات المستخدم
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // ربط القيم
        $stmt->bindParam(":id", $this->id);

        // تنفيذ الاستعلام
        $stmt->execute();

        // التحقق من وجود المستخدم
        if ($stmt->rowCount() > 0) {
            // الحصول على بيانات المستخدم
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // تعيين خصائص المستخدم
            $this->username = $row['username'];
            $this->email = $row['email'];
            $this->full_name = $row['full_name'];
            $this->role = $row['role'];
            $this->profile_image = $row['profile_image'];
            $this->bio = $row['bio'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];

            return true;
        }

        return false;
    }

    /**
     * تحديث معلومات المستخدم
     * @return boolean
     */
    public function update() {
        // استعلام التحديث
        $query = "UPDATE " . $this->table_name . "
                SET
                    full_name = :full_name,
                    email = :email,
                    bio = :bio";

        // إذا تم تحديث كلمة المرور
        if (!empty($this->password)) {
            $query .= ", password = :password";
        }

        // إذا تم تحديث صورة الملف الشخصي
        if (!empty($this->profile_image)) {
            $query .= ", profile_image = :profile_image";
        }

        $query .= " WHERE id = :id";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنظيف البيانات
        $this->full_name = htmlspecialchars(strip_tags($this->full_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->bio = htmlspecialchars(strip_tags($this->bio));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // ربط القيم
        $stmt->bindParam(":full_name", $this->full_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":bio", $this->bio);
        $stmt->bindParam(":id", $this->id);

        // إذا تم تحديث كلمة المرور
        if (!empty($this->password)) {
            // تشفير كلمة المرور
            $this->password = password_hash($this->password, PASSWORD_BCRYPT);
            $stmt->bindParam(":password", $this->password);
        }

        // إذا تم تحديث صورة الملف الشخصي
        if (!empty($this->profile_image)) {
            $this->profile_image = htmlspecialchars(strip_tags($this->profile_image));
            $stmt->bindParam(":profile_image", $this->profile_image);
        }

        // تنفيذ الاستعلام
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    /**
     * الحصول على جميع المستخدمين
     * @return PDOStatement
     */
    public function readAll() {
        // استعلام للحصول على جميع المستخدمين
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";

        // تحضير الاستعلام
        $stmt = $this->conn->prepare($query);

        // تنفيذ الاستعلام
        $stmt->execute();

        return $stmt;
    }

    /**
     * حذف المستخدم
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
