<?php
/**
 * Home Controller (Public)
 * Trang chủ cho khách hàng - hiển thị menu và đặt món
 */

require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/models/MenuItem.php';
require_once BASE_PATH . '/app/models/Table.php';

class HomeController extends Controller {
    
    private $menuItemModel;
    private $tableModel;
    
    public function __construct() {
        $this->menuItemModel = new MenuItem();
        $this->tableModel = new Table();
    }
    
    /**
     * Trang chủ - Hiển thị menu và chọn bàn
     */
    public function index() {
        // Lấy thông tin user nếu đã đăng nhập
        $currentUser = null;
        $token = $_COOKIE['jwt_token'] ?? null;
        if ($token) {
            require_once BASE_PATH . '/helpers/JWT.php';
            $currentUser = JWT::getCurrentUser();
        }
        
        $data = [
            'title' => 'Nhà hàng - Đặt món',
            'menuItems' => $this->menuItemModel->getAll(),
            'currentUser' => $currentUser
            // Không cần load tables nữa - khách sẽ scan QR code tại bàn
        ];
        
        $this->view('home/index', $data);
    }
}
