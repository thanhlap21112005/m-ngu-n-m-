<?php
// app/controllers/UserController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';
class UserController {
    private $userModel;
    // Toàn bộ chức năng quản lý người dùng chỉ dành cho admin
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $db = new DataBase();
        $this->userModel = new UserModel($db);
    }
    private function redirect($url, $type = null, $message = null) {
        if ($message) {
            $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        }
        header("Location: " . $url);
        exit();
    }
    private function isValidRole($role) {
        return in_array($role, ['admin', 'user'], true);
    }
    public function index() {
        $users = $this->userModel->all();
        $currentUser = $_SESSION['user']['username'];
        require_once __DIR__ . '/../views/users/index.php';
    }
    public function create() {
        $error = '';
        $old = ['username' => '', 'role' => 'user'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'username' => trim($_POST['username']),
                'role'     => trim($_POST['role'])
            ];
            $password = $_POST['password'];
            $confirm  = $_POST['password_confirm'];
            if ($old['username'] === '' || $password === '') {
                $error = "Vui lòng nhập tên đăng nhập và mật khẩu!";
            } elseif (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $old['username'])) {
                $error = "Tên đăng nhập 3–50 ký tự, chỉ gồm chữ không dấu, số, dấu _ và dấu chấm!";
            } elseif (strlen($password) < 6) {
                $error = "Mật khẩu tối thiểu 6 ký tự!";
            } elseif ($password !== $confirm) {
                $error = "Mật khẩu nhập lại không khớp!";
            } elseif (!$this->isValidRole($old['role'])) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($this->userModel->findByUsername($old['username'])) {
                $error = "Tên đăng nhập này đã tồn tại!";
            } elseif ($this->userModel->create($old['username'], $password, $old['role'])) {
                $this->redirect("index.php?action=users", 'success', "Đã thêm người dùng " . $old['username'] . ".");
            } else {
                $error = "Thêm mới người dùng thất bại!";
            }
        }
        require_once __DIR__ . '/../views/users/create.php';
    }
    public function edit($id = null) {
        $user = $id !== null ? $this->userModel->findByUsername($id) : null;
        if (!$user) {
            $this->redirect("index.php?action=users", 'danger', "Không tìm thấy người dùng cần sửa.");
        }
        $isSelf = ($user['username'] === $_SESSION['user']['username']);
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $role     = trim($_POST['role']);
            $password = $_POST['password'];
            $confirm  = $_POST['password_confirm'];
            if (!$this->isValidRole($role)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($isSelf && $role !== 'admin') {
                $error = "Không thể tự hạ quyền tài khoản đang đăng nhập!";
            } elseif ($user['role'] === 'admin' && $role !== 'admin' && $this->userModel->countAdmins() <= 1) {
                $error = "Hệ thống phải còn ít nhất một quản trị viên!";
            } elseif ($password !== '' && strlen($password) < 6) {
                $error = "Mật khẩu mới tối thiểu 6 ký tự!";
            } elseif ($password !== $confirm) {
                $error = "Mật khẩu nhập lại không khớp!";
            } elseif ($this->userModel->update($user['username'], $role, $password)) {
                $this->redirect("index.php?action=users", 'success', "Đã cập nhật người dùng " . $user['username'] . ".");
            } else {
                $error = "Cập nhật người dùng thất bại!";
            }
            $user['role'] = $role;
        }
        require_once __DIR__ . '/../views/users/edit.php';
    }
    public function delete($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id === null) {
            $this->redirect("index.php?action=users");
        }
        $user = $this->userModel->findByUsername($id);
        if (!$user) {
            $this->redirect("index.php?action=users", 'danger', "Không tìm thấy người dùng cần xóa.");
        }
        if ($user['username'] === $_SESSION['user']['username']) {
            $this->redirect("index.php?action=users", 'warning', "Không thể tự xóa tài khoản đang đăng nhập!");
        }
        if ($user['role'] === 'admin' && $this->userModel->countAdmins() <= 1) {
            $this->redirect("index.php?action=users", 'warning', "Không thể xóa quản trị viên cuối cùng!");
        }
        $this->userModel->delete($user['username']);
        $this->redirect("index.php?action=users", 'success', "Đã xóa người dùng " . $user['username'] . ".");
    }
}
