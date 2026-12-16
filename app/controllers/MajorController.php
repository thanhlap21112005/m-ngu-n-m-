<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';
class MajorController {
    private $majorModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $db = new DataBase();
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
    private function validate($major_code, $major_name) {
        if ($major_code === '' || $major_name === '') {
            return "Vui lòng nhập đầy đủ thông tin!";
        }
        if (!preg_match('/^[A-Z0-9]{1,5}$/', $major_code)) {
            return "Mã ngành chỉ gồm chữ không dấu và số, tối đa 5 ký tự!";
        }
        if (mb_strlen($major_name) > 100) {
            return "Tên ngành tối đa 100 ký tự!";
        }
        return '';
    }
    public function index() {
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/majors/index.php';
    }
    public function create() {
        $this->requireAdmin();
        $error = '';
        $old = ['major_code' => '', 'major_name' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'major_code' => strtoupper(trim($_POST['major_code'])),
                'major_name' => trim($_POST['major_name'])
            ];
            $error = $this->validate($old['major_code'], $old['major_name']);
            if ($error === '' && $this->majorModel->findById($old['major_code'])) {
                $error = "Mã ngành này đã tồn tại!";
            }
            if ($error === '') {
                if ($this->majorModel->create($old['major_code'], $old['major_name'])) {
                    $this->redirect("index.php?action=majors", 'success', "Đã thêm ngành " . $old['major_code'] . ".");
                }
                $error = "Thêm mới ngành thất bại!";
            }
        }
        require_once __DIR__ . '/../views/majors/create.php';
    }
    public function edit($id = null) {
        $this->requireAdmin();
        $major = $id !== null ? $this->majorModel->findById($id) : null;
        if (!$major) {
            $this->redirect("index.php?action=majors", 'danger', "Không tìm thấy ngành cần sửa.");
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major['major_name'] = trim($_POST['major_name']);
            $error = $this->validate($major['major_code'], $major['major_name']);
            if ($error === '') {
                if ($this->majorModel->update($major['major_code'], $major['major_name'])) {
                    $this->redirect("index.php?action=majors", 'success', "Đã cập nhật ngành " . $major['major_code'] . ".");
                }
                $error = "Cập nhật ngành thất bại!";
            }
        }
        require_once __DIR__ . '/../views/majors/edit.php';
    }
    public function delete($id = null) {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id === null) {
            $this->redirect("index.php?action=majors");
        }
        $major = $this->majorModel->findById($id);
        if (!$major) {
            $this->redirect("index.php?action=majors", 'danger', "Không tìm thấy ngành cần xóa.");
        }
        $count = $this->majorModel->countClasses($id);
        if ($count > 0) {
            $this->redirect("index.php?action=majors", 'warning',
                "Không thể xóa ngành " . $id . " vì còn " . $count . " lớp. Hãy xóa hoặc chuyển các lớp sang ngành khác trước.");
        }
        $this->majorModel->delete($id);
        $this->redirect("index.php?action=majors", 'success', "Đã xóa ngành " . $id . ".");
    }
}
