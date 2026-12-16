<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';
class ClassController {
    private $classModel;
    private $majorModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $db = new DataBase();
        $this->classModel = new ClassModel($db);
        $this->majorModel = new MajorModel($db);
    }
    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }
    private function redirect($url, $type = null, $message = null) {
        if ($message) {
            $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        }
        header("Location: " . $url);
        exit();
    }
    // Kiểm tra dữ liệu form, trả về chuỗi lỗi hoặc '' nếu hợp lệ
    private function validate($class_code, $class_name, $major_code) {
        if ($class_code === '' || $class_name === '' || $major_code === '') {
            return "Vui lòng nhập đầy đủ thông tin!";
        }
        if (!preg_match('/^[A-Z0-9]{1,15}$/', $class_code)) {
            return "Mã lớp chỉ gồm chữ không dấu và số, tối đa 15 ký tự!";
        }
        if (mb_strlen($class_name) > 100) {
            return "Tên lớp tối đa 100 ký tự!";
        }
        if (!$this->majorModel->findById($major_code)) {
            return "Ngành đào tạo không tồn tại!";
        }
        return '';
    }
    public function index() {
        $selected_major = isset($_GET['major_code']) ? $_GET['major_code'] : null;
        $classes = $this->classModel->all($selected_major);
        $majors  = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/index.php';
    }
    public function create() {
        $this->requireAdmin();
        $error = '';
        $old = ['class_code' => '', 'class_name' => '', 'major_code' => isset($_GET['major_code']) ? $_GET['major_code'] : ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'class_code' => strtoupper(trim($_POST['class_code'])),
                'class_name' => trim($_POST['class_name']),
                'major_code' => trim($_POST['major_code'])
            ];
            $error = $this->validate($old['class_code'], $old['class_name'], $old['major_code']);
            if ($error === '' && $this->classModel->findById($old['class_code'])) {
                $error = "Mã lớp này đã tồn tại!";
            }
            if ($error === '') {
                if ($this->classModel->create($old['class_code'], $old['class_name'], $old['major_code'])) {
                    $this->redirect("index.php?action=classes", 'success', "Đã thêm lớp " . $old['class_code'] . ".");
                }
                $error = "Thêm mới lớp thất bại!";
            }
        }
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/create.php';
    }
    public function edit($id = null) {
        $this->requireAdmin();
        $class = $id !== null ? $this->classModel->findById($id) : null;
        if (!$class) {
            $this->redirect("index.php?action=classes", 'danger', "Không tìm thấy lớp cần sửa.");
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class['class_name'] = trim($_POST['class_name']);
            $class['major_code'] = trim($_POST['major_code']);
            $error = $this->validate($class['class_code'], $class['class_name'], $class['major_code']);
            if ($error === '') {
                if ($this->classModel->update($class['class_code'], $class['class_name'], $class['major_code'])) {
                    $this->redirect("index.php?action=classes", 'success', "Đã cập nhật lớp " . $class['class_code'] . ".");
                }
                $error = "Cập nhật lớp thất bại!";
            }
        }
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/edit.php';
    }
    // Chỉ nhận POST (form có nút Xóa) để tránh xóa nhầm khi chỉ mở một đường link
    public function delete($id = null) {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id === null) {
            $this->redirect("index.php?action=classes");
        }
        $class = $this->classModel->findById($id);
        if (!$class) {
            $this->redirect("index.php?action=classes", 'danger', "Không tìm thấy lớp cần xóa.");
        }
        $count = $this->classModel->countStudents($id);
        if ($count > 0) {
            $this->redirect("index.php?action=classes", 'warning',
                "Không thể xóa lớp " . $id . " vì còn " . $count . " sinh viên. Hãy chuyển hoặc xóa sinh viên trước.");
        }
        $this->classModel->delete($id);
        $this->redirect("index.php?action=classes", 'success', "Đã xóa lớp " . $id . ".");
    }
}
