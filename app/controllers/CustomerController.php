<?php
/**
 * Customer Controller (Public)
 * Route: /customer/*
 * Xử lý đặt món cho khách hàng (không cần đăng nhập)
 */

require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/models/MenuItem.php';
require_once BASE_PATH . '/app/models/Table.php';
require_once BASE_PATH . '/app/models/CustomerOrder.php';

class CustomerController extends Controller {
    
    private $menuItemModel;
    private $tableModel;
    private $orderModel;
    
    public function __construct() {
        $this->menuItemModel = new MenuItem();
        $this->tableModel = new Table();
        $this->orderModel = new CustomerOrder();
    }
    
    /**
     * Trang chủ - hiển thị menu và chọn bàn
     */
    public function index() {
        $data = [
            'title' => 'Đặt món',
            'tables' => $this->tableModel->getFreeTables(),
            'menuItems' => $this->menuItemModel->getAll()
        ];
        
        $this->view('customer/index', $data);
    }
    
    /**
     * API: Lấy danh sách bàn trống
     */
    public function getFreeTables() {
        $tables = $this->tableModel->getFreeTables();
        $this->jsonResponse([
            'success' => true,
            'data' => $tables
        ]);
    }
    
    /**
     * API: Lấy danh sách món ăn
     */
    public function getMenu() {
        $menuItems = $this->menuItemModel->getAll();
        $this->jsonResponse([
            'success' => true,
            'data' => $menuItems
        ]);
    }
    
    /**
     * API: Tạo đơn đặt món
     */
    public function createOrder() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Method not allowed'
            ], 405);
        }
        
        // Lấy data từ request
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validate
        if (empty($input['table_id'])) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Vui lòng chọn bàn'
            ], 400);
        }
        
        if (empty($input['items']) || !is_array($input['items'])) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Vui lòng chọn món'
            ], 400);
        }
        
        // Kiểm tra bàn còn trống không
        $table = $this->tableModel->getById($input['table_id']);
        if (!$table || $table['status'] !== 'free') {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Bàn không khả dụng'
            ], 400);
        }
        
        // Tạo đơn hàng
        $orderData = [
            'table_id' => $input['table_id'],
            'customer_name' => $input['customer_name'] ?? 'Khách',
            'customer_phone' => $input['customer_phone'] ?? '',
            'note' => $input['note'] ?? '',
            'items' => $input['items']
        ];
        
        $orderId = $this->orderModel->create($orderData);
        
        if ($orderId) {
            // Cập nhật trạng thái bàn
            $this->tableModel->updateStatus($input['table_id'], 'occupied');
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Đặt món thành công',
                'data' => [
                    'order_id' => $orderId
                ]
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Có lỗi xảy ra, vui lòng thử lại'
            ], 500);
        }
    }
    
    /**
     * Xem trạng thái đơn hàng
     */
    public function orderStatus($orderId) {
        $order = $this->orderModel->getById($orderId);
        
        if (!$order) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }
        
        $this->jsonResponse([
            'success' => true,
            'data' => $order
        ]);
    }
    
    /**
     * JSON response helper
     */
    private function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
