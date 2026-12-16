<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    // Danh sách lớp kèm tên ngành và số sinh viên (dùng cho sidebar, form chọn lớp, trang quản lý lớp)
    public function all($major_code_filter = null) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name, COUNT(s.student_id) AS student_count
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code
                LEFT JOIN students s ON s.class_code = c.class_code";
        if ($major_code_filter) {
            $sql .= " WHERE c.major_code = :major_code";
        }
        $sql .= " GROUP BY c.class_code, c.class_name, c.major_code, m.major_name
                  ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        if ($major_code_filter) {
            $stmt->bindValue(':major_code', $major_code_filter, PDO::PARAM_STR);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT c.*, m.major_name
                               FROM classes c
                               JOIN majors m ON c.major_code = m.major_code
                               WHERE c.class_code = :code LIMIT 1");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    public function create($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO classes (class_code, class_name, major_code) VALUES (:code, :name, :major)");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
    // Mã lớp là khóa chính nên không cho sửa, chỉ sửa tên và ngành
    public function update($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE classes SET class_name = :name, major_code = :major WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
    public function delete($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM classes WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
    // Đếm sinh viên của lớp: khóa ngoại để ON DELETE CASCADE nên phải chặn xóa lớp còn sinh viên
    public function countStudents($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
