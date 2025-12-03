<?php
/**
 * User Controller (Admin)
 * Route: /admin/user
 * Quản lý người dùng/nhân viên
 */

require_once BASE_PATH . '/core/AdminController.php';
require_once BASE_PATH . '/app/models/User.php';
require_once BASE_PATH . '/config/database.php';

class UserController extends AdminController {
    
    private $userModel;
    
    public function __construct() {
        parent::__construct();
        $this->userModel = new User();
    }
    
    public function index() {
        $data = [
            'user' => $this->currentUser,
            'title' => 'Quản lý Người dùng',
            'page_title' => 'Người dùng',
            'active_menu' => 'user',
            'content_view' => BASE_PATH . '/app/views/user/index.php'
        ];
        
        $this->layout('layouts/dashboard', $data);
    }
    
    /**
     * API: Lấy danh sách người dùng
     */
    public function getData() {
        try {
            $search = $_GET['search'] ?? '';
            $role = $_GET['role'] ?? '';
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = 20;
            $offset = ($page - 1) * $limit;
            
            $db = Database::getInstance()->getConnection();
            
            $where = [];
            $params = [];
            
            if ($search) {
                $where[] = "(username LIKE ? OR fullname LIKE ?)";
                $params[] = "%{$search}%";
                $params[] = "%{$search}%";
                $params[] = "%{$search}%";
            }
            
            if ($role) {
                $where[] = "role = ?";
                $params[] = $role;
            }
            
            $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
            
            // Count
            $sql = "SELECT COUNT(*) as total FROM users $whereClause";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Get users
            $sql = "SELECT id, username, fullname, role, created_at, updated_at 
                    FROM users $whereClause ORDER BY id DESC LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $this->jsonResponse([
                'success' => true,
                'data' => $users,
                'pagination' => [
                    'current_page' => $page,
                    'total' => $total,
                    'per_page' => $limit,
                    'total_pages' => ceil($total / $limit)
                ]
            ]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Lấy thông tin một user
     */
    public function show($id) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT id, username, fullname, role, created_at, updated_at 
                    FROM users WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                $this->jsonResponse([
                    'success' => true,
                    'data' => $user
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Không tìm thấy người dùng'
                ], 404);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Tạo user mới
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        try {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $fullname = trim($_POST['fullname'] ?? '');
         
            $role = $_POST['role'] ?? 'staff';
            
            // Validate
            if (empty($username) || empty($password) || empty($fullname)) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Vui lòng nhập đầy đủ thông tin'
                ], 400);
                return;
            }
            
            if (strlen($password) < 6) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Mật khẩu phải có ít nhất 6 ký tự'
                ], 400);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            // Check username exists
            $sql = "SELECT id FROM users WHERE username = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Tên đăng nhập đã tồn tại'
                ], 400);
                return;
            }
            
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $sql = "INSERT INTO users (username, password, fullname, role) 
                    VALUES (?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$username, $hashedPassword, $fullname, $role]);
            
            if ($result) {
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Thêm người dùng thành công'
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Thêm người dùng thất bại'
                ], 500);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Cập nhật user
     */
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        try {
            $fullname = trim($_POST['fullname'] ?? '');
          
            $role = $_POST['role'] ?? 'staff';
            $password = trim($_POST['password'] ?? '');
            
            if (empty($fullname)) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Vui lòng nhập họ tên'
                ], 400);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            // Update without password
            if (empty($password)) {
                $sql = "UPDATE users SET fullname = ?, role = ? WHERE id = ?";
                $stmt = $db->prepare($sql);
                $result = $stmt->execute([$fullname, $role, $id]);
            } else {
                // Update with password
                if (strlen($password) < 6) {
                    $this->jsonResponse([
                        'success' => false,
                        'message' => 'Mật khẩu phải có ít nhất 6 ký tự'
                    ], 400);
                    return;
                }
                
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET fullname = ?, role = ?, password = ? WHERE id = ?";
                $stmt = $db->prepare($sql);
                $result = $stmt->execute([$fullname, $role, $hashedPassword, $id]);
            }
            
            if ($result) {
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Cập nhật người dùng thành công'
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Cập nhật người dùng thất bại'
                ], 500);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Xóa user
     */
    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        try {
            // Không cho xóa chính mình
            if ($id == $this->currentUser['id']) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Không thể xóa tài khoản của chính mình'
                ], 400);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$id]);
            
            if ($result) {
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Xóa người dùng thành công'
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Xóa người dùng thất bại'
                ], 500);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
}
