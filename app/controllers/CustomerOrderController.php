<?php
/**
 * Customer Order Controller
 * Xử lý đơn hàng từ khách scan QR code với JWT authentication
 * Route: /customer-order/*
 */

require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/models/Table.php';
require_once BASE_PATH . '/app/models/MenuItem.php';
require_once BASE_PATH . '/app/models/CustomerOrder.php';
require_once BASE_PATH . '/helpers/JWT.php';
require_once BASE_PATH . '/config/database.php';

class CustomerOrderController extends Controller {
    
    private $tableModel;
    private $menuItemModel;
    private $orderModel;
    private $jwt;
    
    public function __construct() {
        $this->tableModel = new Table();
        $this->menuItemModel = new MenuItem();
        $this->orderModel = new CustomerOrder();
        $this->jwt = new JWT();
    }
    
    /**
     * Default index method - Redirect về trang chủ
     */
    public function index() {
        header('Location: ' . BASE_URL);
        exit;
    }
    
    /**
     * Trang scan QR code - Nhập tên khách hàng
     * URL: /customer-order/scan/{qr_token}
     */
    public function scan($qrToken) {
        // Tìm bàn theo QR token
        $table = $this->tableModel->getByQrToken($qrToken);
        
        if (!$table) {
            echo "<!DOCTYPE html>
            <html lang='vi'>
            <head>
                <meta charset='UTF-8'>
                <title>Lỗi</title>
                <style>
                    body { font-family: Arial; text-align: center; padding: 50px; }
                    .error { color: #dc3545; font-size: 1.2rem; }
                </style>
            </head>
            <body>
                <div class='error'>❌ Mã QR không hợp lệ hoặc đã hết hạn</div>
            </body>
            </html>";
            return;
        }
        
        // Hiển thị form nhập tên (cho phép đặt nhiều lần)
        $this->view('order/enter_name', [
            'table' => $table,
            'qr_token' => $qrToken
        ]);
    }
    
    /**
     * Xử lý bắt đầu session cho khách - Tạo JWT token và cập nhật trạng thái bàn
     * POST: /customer-order/startOrder
     */
    public function startOrder() {
        header('Content-Type: application/json; charset=utf-8');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        $qrToken = $input['qr_token'] ?? '';
        $customerName = trim($input['customer_name'] ?? '');
        
        // Validate
        if (empty($qrToken) || empty($customerName)) {
            $this->json([
                'success' => false,
                'message' => 'Vui lòng nhập đầy đủ thông tin'
            ], 400);
            return;
        }
        
        // Tìm bàn
        $table = $this->tableModel->getByQrToken($qrToken);
        if (!$table) {
            $this->json([
                'success' => false,
                'message' => 'Mã QR không hợp lệ'
            ], 404);
            return;
        }
        
        // Cập nhật trạng thái bàn thành occupied
        $this->tableModel->occupy($table['id']);
        
        // Tạo JWT token cho khách hàng (2 giờ)
        $payload = [
            'customer_name' => $customerName,
            'table_id' => $table['id'],
            'table_number' => $table['table_number'],
            'qr_token' => $qrToken,
            'type' => 'customer'
        ];
        
        $token = $this->jwt->encode($payload, JWT_CUSTOMER_EXPIRATION);
        
        // Lưu token vào cookie
        setcookie('customer_token', $token, time() + JWT_CUSTOMER_EXPIRATION, '/', '', false, true);
        
        $this->json([
            'success' => true,
            'token' => $token,
            'table' => $table,
            'redirect' => BASE_URL . '/customer-order/menu'
        ]);
    }
    
    /**
     * Trang đặt món - Chọn món và số lượng
     * URL: /customer-order/menu
     */
    public function menu() {
        // Kiểm tra JWT token
        $token = $_COOKIE['customer_token'] ?? null;
        
        if (!$token) {
            $this->redirect('/');
            return;
        }
        
        $decoded = $this->jwt->decode($token);
        if (!$decoded || !isset($decoded['table_id']) || $decoded['type'] !== 'customer') {
            setcookie('customer_token', '', time() - 3600, '/');
            $this->redirect('/');
            return;
        }
        
        // Lấy thông tin bàn
        $table = $this->tableModel->getById($decoded['table_id']);
        if (!$table) {
            $this->redirect('/');
            return;
        }
        
        // Lấy menu
        $menuItems = $this->menuItemModel->getAll();
        
        // Hiển thị trang đặt món
        $this->view('order/menu', [
            'customerName' => $decoded['customer_name'],
            'table' => $table,
            'menuItems' => $menuItems
        ]);
    }
    
    /**
     * Xử lý đặt món
     * POST: /customer-order/place
     */
    public function place() {
        header('Content-Type: application/json; charset=utf-8');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        // Kiểm tra JWT token
        $token = $_COOKIE['customer_token'] ?? null;
        if (!$token) {
            $this->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập lại'
            ], 401);
            return;
        }
        
        $decoded = $this->jwt->decode($token);
        if (!$decoded || !isset($decoded['table_id']) || $decoded['type'] !== 'customer') {
            $this->json([
                'success' => false,
                'message' => 'Token không hợp lệ'
            ], 401);
            return;
        }
        
        // Get input
        $input = json_decode(file_get_contents('php://input'), true);
        $items = $input['items'] ?? [];
        
        if (empty($items)) {
            $this->json([
                'success' => false,
                'message' => 'Vui lòng chọn ít nhất một món'
            ], 400);
            return;
        }
        
        // Tạo đơn hàng
        $orderData = [
            'table_id' => $decoded['table_id'],
            'customer_name' => $decoded['customer_name'],
            'items' => $items,
            'note' => $input['note'] ?? ''
        ];
        
        // Tạo order trong database
        $db = Database::getInstance()->getConnection();
        
        try {
            $db->beginTransaction();
            
            // Insert vào customer_orders
            $sql = "INSERT INTO customer_orders (table_id, customer_name, status, created_at) 
                    VALUES (?, ?, 'pending', NOW())";
            $stmt = $db->prepare($sql);
            $stmt->execute([$orderData['table_id'], $orderData['customer_name']]);
            $orderId = $db->lastInsertId();
            
            // Insert order items
            foreach ($items as $item) {
                $sql = "INSERT INTO customer_order_items (order_id, menu_item_id, quantity, price) 
                        VALUES (?, ?, ?, ?)";
                $stmt = $db->prepare($sql);
                $stmt->execute([
                    $orderId,
                    $item['menu_item_id'],
                    $item['quantity'],
                    $item['price']
                ]);
            }
            
            $db->commit();
            
            $this->json([
                'success' => true,
                'order_id' => $orderId,
                'message' => 'Đặt món thành công!'
            ]);
            
        } catch (Exception $e) {
            $db->rollBack();
            $this->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Lấy danh sách đơn hàng của khách trong session hiện tại
     * GET: /customer-order/myOrders
     */
    public function myOrders() {
        header('Content-Type: application/json; charset=utf-8');
        
        // Kiểm tra JWT token
        $token = $_COOKIE['customer_token'] ?? null;
        if (!$token) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
            return;
        }
        
        $decoded = $this->jwt->decode($token);
        if (!$decoded || !isset($decoded['table_id']) || $decoded['type'] !== 'customer') {
            $this->json(['success' => false, 'message' => 'Invalid token'], 401);
            return;
        }
        
        try {
            $db = Database::getInstance()->getConnection();
            
            // Lấy tất cả đơn hàng của bàn trong session hiện tại
            $sql = "SELECT co.*, COUNT(coi.id) as total_items
                    FROM customer_orders co
                    LEFT JOIN customer_order_items coi ON co.id = coi.order_id
                    WHERE co.table_id = ? AND co.customer_name = ?
                    AND co.created_at >= DATE_SUB(NOW(), INTERVAL 3 HOUR)
                    GROUP BY co.id
                    ORDER BY co.created_at DESC";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([$decoded['table_id'], $decoded['customer_name']]);
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Lấy chi tiết món cho mỗi đơn
            foreach ($orders as &$order) {
                $sql = "SELECT coi.*, mi.name as menu_name
                        FROM customer_order_items coi
                        JOIN menu_item mi ON coi.menu_item_id = mi.id
                        WHERE coi.order_id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$order['id']]);
                $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            
            $this->json([
                'success' => true,
                'orders' => $orders,
                'table_id' => $decoded['table_id']
            ]);
            
        } catch (Exception $e) {
            $this->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Trang cảm ơn sau khi đặt món (hoặc xem lại đơn hàng)
     */
    public function success($orderId = null) {
        echo "<!DOCTYPE html>
        <html lang='vi'>
        <head>
            <meta charset='UTF-8'>
            <title>Đặt món thành công</title>
            <style>
                body { font-family: Arial; text-align: center; padding: 50px; }
                .success { color: #28a745; font-size: 1.5rem; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='success'>✅ Đặt món thành công!</div>
            <p>Món ăn của bạn đang được chuẩn bị.</p>
            <a href='" . BASE_URL . "/customer-order/menu'>← Tiếp tục đặt món</a>
        </body>
        </html>";
    }
}
