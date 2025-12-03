<?php
/**
 * Admin Order Controller
 * Route: /admin/order
 * Quản lý đơn hàng (admin view) và tạo đơn thủ công
 */

require_once BASE_PATH . '/core/AdminController.php';
require_once BASE_PATH . '/app/models/CustomerOrder.php';
require_once BASE_PATH . '/app/models/Table.php';
require_once BASE_PATH . '/app/models/MenuItem.php';
require_once BASE_PATH . '/config/database.php';

class OrderController extends AdminController {
    
    private $orderModel;
    private $tableModel;
    private $menuItemModel;
    
    public function __construct() {
        parent::__construct();
        $this->orderModel = new CustomerOrder();
        $this->tableModel = new Table();
        $this->menuItemModel = new MenuItem();
    }
    
    public function index() {
        // Hiển thị danh sách đơn hàng
        $data = [
            'user' => $this->currentUser,
            'title' => 'Quản lý Đơn hàng',
            'page_title' => 'Đơn hàng',
            'active_menu' => 'order',
            'content_view' => BASE_PATH . '/app/views/order/index.php'
        ];
        
        $this->layout('layouts/dashboard', $data);
    }
    
    /**
     * API: Lấy danh sách đơn hàng (với phân trang và filter)
     */
    public function list() {
        try {
            $page = (int)($_GET['page'] ?? 1);
            $limit = 20;
            $offset = ($page - 1) * $limit;
            
            // Filters
            $status = $_GET['status'] ?? '';
            $table = $_GET['table'] ?? '';
            $customer = $_GET['customer'] ?? '';
            
            $db = Database::getInstance()->getConnection();
            
            // Build query
            $where = [];
            $params = [];
            
            if ($status) {
                $where[] = "co.status = ?";
                $params[] = $status;
            }
            
            if ($table) {
                $where[] = "rt.table_number LIKE ?";
                $params[] = "%{$table}%";
            }
            
            if ($customer) {
                $where[] = "co.customer_name LIKE ?";
                $params[] = "%{$customer}%";
            }
            
            $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
            
            // Get total count
            $countSql = "SELECT COUNT(*) as total 
                        FROM customer_orders co
                        JOIN restaurant_table rt ON co.table_id = rt.id
                        $whereClause";
            $stmt = $db->prepare($countSql);
            $stmt->execute($params);
            $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Get orders
            $sql = "SELECT co.*, rt.table_number,
                    COALESCE(
                        (SELECT SUM(coi.price * coi.quantity) 
                         FROM customer_order_items coi 
                         WHERE coi.order_id = co.id), 
                        0
                    ) as total_amount
                    FROM customer_orders co
                    JOIN restaurant_table rt ON co.table_id = rt.id
                    $whereClause
                    ORDER BY co.created_at DESC
                    LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $this->jsonResponse([
                'success' => true,
                'orders' => $orders,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => ceil($total / $limit),
                    'total_records' => $total,
                    'per_page' => $limit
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
     * Trang tạo đơn hàng thủ công (admin)
     */
    public function create() {
        $data = [
            'user' => $this->currentUser,
            'title' => 'Tạo Đơn hàng',
            'page_title' => 'Tạo Đơn hàng mới',
            'active_menu' => 'order',
            'content_view' => BASE_PATH . '/app/views/order/create.php'
        ];
        
        $this->layout('layouts/dashboard', $data);
    }
    
    /**
     * API: Lấy danh sách bàn trống
     */
    public function getFreeTables() {
        $tables = $this->tableModel->getByStatus('free');
        $this->jsonResponse([
            'success' => true,
            'data' => $tables
        ]);
    }
    
    /**
     * API: Lấy danh sách món ăn
     */
    public function getMenuItems() {
        $items = $this->menuItemModel->getAll();
        $this->jsonResponse([
            'success' => true,
            'data' => $items
        ]);
    }
    
    /**
     * API: Tạo đơn hàng thủ công
     */
    public function store() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
                return;
            }
            
            $tableId = (int)($_POST['table_id'] ?? 0);
            $customerName = trim($_POST['customer_name'] ?? '');
            $items = json_decode($_POST['items'] ?? '[]', true);
            
            // Validate
            if (!$tableId || empty($customerName) || empty($items)) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Vui lòng nhập đầy đủ thông tin'
                ], 400);
                return;
            }
            
            // Kiểm tra bàn
            $table = $this->tableModel->getById($tableId);
            if (!$table) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Bàn không tồn tại'
                ], 404);
                return;
            }
            
            // Tạo đơn hàng
            $db = Database::getInstance()->getConnection();
            
            try {
                $db->beginTransaction();
                
                // Insert vào customer_orders
                $sql = "INSERT INTO customer_orders (table_id, customer_name, status, created_at) 
                        VALUES (?, ?, 'pending', NOW())";
                $stmt = $db->prepare($sql);
                $stmt->execute([$tableId, $customerName]);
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
                
                // Đặt bàn
                $this->tableModel->occupy($tableId);
                
                $db->commit();
                
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Tạo đơn hàng thành công',
                    'order_id' => $orderId
                ]);
            } catch (Exception $e) {
                $db->rollBack();
                throw $e;
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Cập nhật đơn hàng (thêm món)
     */
    public function update($id) {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
                return;
            }
            
            $items = json_decode($_POST['items'] ?? '[]', true);
            
            if (empty($items)) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Vui lòng chọn ít nhất một món'
                ], 400);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            try {
                $db->beginTransaction();
                
                // Kiểm tra đơn hàng tồn tại
                $sql = "SELECT * FROM customer_orders WHERE id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$id]);
                $order = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$order) {
                    $this->jsonResponse([
                        'success' => false,
                        'message' => 'Đơn hàng không tồn tại'
                    ], 404);
                    return;
                }
                
                // Chỉ cho phép cập nhật đơn pending, confirmed, preparing
                if (!in_array($order['status'], ['pending', 'confirmed', 'preparing'])) {
                    $this->jsonResponse([
                        'success' => false,
                        'message' => 'Không thể cập nhật đơn hàng đã hoàn thành hoặc hủy'
                    ], 400);
                    return;
                }
                
                // Thêm các món mới vào đơn
                foreach ($items as $item) {
                    // Kiểm tra xem món đã có trong đơn chưa
                    $sql = "SELECT id, quantity FROM customer_order_items 
                            WHERE order_id = ? AND menu_item_id = ?";
                    $stmt = $db->prepare($sql);
                    $stmt->execute([$id, $item['menu_item_id']]);
                    $existingItem = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($existingItem) {
                        // Cập nhật số lượng
                        $sql = "UPDATE customer_order_items 
                                SET quantity = quantity + ? 
                                WHERE id = ?";
                        $stmt = $db->prepare($sql);
                        $stmt->execute([$item['quantity'], $existingItem['id']]);
                    } else {
                        // Thêm món mới
                        $sql = "INSERT INTO customer_order_items (order_id, menu_item_id, quantity, price) 
                                VALUES (?, ?, ?, ?)";
                        $stmt = $db->prepare($sql);
                        $stmt->execute([
                            $id,
                            $item['menu_item_id'],
                            $item['quantity'],
                            $item['price']
                        ]);
                    }
                }
                
                $db->commit();
                
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Cập nhật đơn hàng thành công'
                ]);
            } catch (Exception $e) {
                $db->rollBack();
                throw $e;
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function detail($id) {
        try {
            $db = Database::getInstance()->getConnection();
            
            // Get order info
            $sql = "SELECT co.*, rt.table_number,
                    COALESCE(
                        (SELECT SUM(coi.price * coi.quantity) 
                         FROM customer_order_items coi 
                         WHERE coi.order_id = co.id), 
                        0
                    ) as total_amount
                    FROM customer_orders co
                    JOIN restaurant_table rt ON co.table_id = rt.id
                    WHERE co.id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$id]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$order) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Đơn hàng không tồn tại'
                ], 404);
                return;
            }
            
            // Get order items
            $sql = "SELECT coi.*, mi.name as menu_item_name 
                    FROM customer_order_items coi
                    JOIN menu_item mi ON coi.menu_item_id = mi.id
                    WHERE coi.order_id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$id]);
            $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $this->jsonResponse([
                'success' => true,
                'order' => $order
            ]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function updateStatus($id) {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
                return;
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            $status = $input['status'] ?? '';
            
            $validStatuses = ['pending', 'confirmed', 'preparing', 'served', 'paid', 'cancelled'];
            if (!in_array($status, $validStatuses)) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Trạng thái không hợp lệ'
                ], 400);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            // Update status
            $sql = "UPDATE customer_orders SET status = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$status, $id]);
            
            // If paid or cancelled, free the table
            if (in_array($status, ['paid', 'cancelled'])) {
                $sql = "SELECT table_id FROM customer_orders WHERE id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$id]);
                $order = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($order) {
                    $this->tableModel->free($order['table_id']);
                }
            }
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Cập nhật trạng thái đơn hàng thành công'
            ]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Thanh toán đơn hàng (cộng vào doanh thu)
     */
    public function payOrder($id) {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            // Lấy thông tin đơn hàng
            $sql = "SELECT * FROM customer_orders WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$id]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$order) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Đơn hàng không tồn tại'
                ], 404);
                return;
            }
            
            // Chỉ cho phép thanh toán đơn đang ở trạng thái served
            if ($order['status'] !== 'served') {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Chỉ có thể thanh toán đơn hàng đã phục vụ'
                ], 400);
                return;
            }
            
            $db->beginTransaction();
            
            try {
                // Check if payment_time column exists
                $checkColumn = $db->query("SHOW COLUMNS FROM customer_orders LIKE 'payment_time'")->rowCount();
                
                // Cập nhật trạng thái đơn hàng thành paid (đã thanh toán)
                $sql = "UPDATE customer_orders 
                        SET status = 'paid', 
                            payment_time = NOW(), 
                            updated_at = NOW() 
                        WHERE id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$id]);
                
                // Calculate total amount
                $sql = "SELECT COALESCE(SUM(price * quantity), 0) as total 
                        FROM customer_order_items 
                        WHERE order_id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$id]);
                $totalAmount = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
                
                // Ghi vào bảng revenue (nếu có)
                // Kiểm tra xem bảng revenue có tồn tại không
                $tableExists = $db->query("SHOW TABLES LIKE 'revenue'")->rowCount() > 0;
                
                if ($tableExists) {
                    // Check revenue table structure
                    $columns = $db->query("DESCRIBE revenue")->fetchAll(PDO::FETCH_COLUMN);
                    
                    if (in_array('amount', $columns) && in_array('payment_date', $columns)) {
                        $sql = "INSERT INTO revenue (order_id, amount, payment_date, created_by) 
                                VALUES (?, ?, NOW(), ?)";
                        $stmt = $db->prepare($sql);
                        $stmt->execute([$id, $totalAmount, $this->currentUser['id']]);
                    }
                }
                
                // Trả bàn về trạng thái free
                $this->tableModel->free($order['table_id']);
                
                $db->commit();
                
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Thanh toán đơn hàng thành công'
                ]);
            } catch (Exception $e) {
                $db->rollBack();
                throw $e;
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
}

