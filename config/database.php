<?php
/**
 * ملف الاتصال بقاعدة البيانات
 */
class Database {
    private $host = "localhost";
    private $db_name = "cms_db";
    private $username = "root";
    private $password = "";
    private $conn;

    /**
     * دالة الاتصال بقاعدة البيانات
     * @return PDO
     */
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
                )
            );
        } catch(PDOException $e) {
            echo "خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage();
        }

        return $this->conn;
    }
}
?>
