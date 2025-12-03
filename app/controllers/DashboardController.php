<?php
/**
 * Dashboard Controller
 * Yêu cầu đăng nhập với role admin hoặc manager
 */

require_once BASE_PATH . '/core/AdminController.php';
require_once BASE_PATH . '/app/models/Table.php';
require_once BASE_PATH . '/app/models/CustomerOrder.php';
require_once BASE_PATH . '/app/models/MenuItem.php';

class DashboardController extends AdminController {
    
    private $tableModel;
    private $orderModel;
    private $menuModel;
    
    public function __construct() {
        parent::__construct();
        $this->tableModel = new Table();
        $this->orderModel = new CustomerOrder();
        $this->menuModel = new MenuItem();
    }
    
    public function index() {
        // currentUser đã được set sẵn từ AdminController
        $data = [
            'user' => $this->currentUser,
            'title' => 'Dashboard - Quản lý nhà hàng',
            'page_title' => 'Dashboard',
            'active_menu' => 'dashboard',
            'content_view' => BASE_PATH . '/app/views/dashboard/index.php'
        ];
        
        $this->layout('layouts/dashboard', $data);
    }
    
    /**
     * API: Lấy thống kê tổng quan
     */
    public function getStats() {
        header('Content-Type: application/json');
        
        try {
            $db = Database::getInstance()->getConnection();
            
            // 1. Tổng doanh thu (từ đơn đã thanh toán - hỗ trợ cả 'paid', 'completed', 'served')
            $sql = "SELECT COALESCE(SUM(total_amount), 0) as total_revenue
                    FROM customer_orders 
                    WHERE status IN ('paid', 'completed')";
            $stmt = $db->query($sql);
            $revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'];
            
            // 2. Doanh thu hôm nay
            $sql = "SELECT COALESCE(SUM(total_amount), 0) as today_revenue
                    FROM customer_orders 
                    WHERE status IN ('paid', 'completed')
                    AND DATE(COALESCE(payment_time, updated_at)) = CURDATE()";
            $stmt = $db->query($sql);
            $todayRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['today_revenue'];
            
            // 3. Số món ăn
            $sql = "SELECT COUNT(*) as total FROM menu_item";
            $stmt = $db->query($sql);
            $menuItems = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // 4. Số nguyên liệu
            $sql = "SELECT COUNT(*) as total FROM ingredient";
            $stmt = $db->query($sql);
            $ingredients = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // 5. Số bàn
            $sql = "SELECT COUNT(*) as total FROM restaurant_table";
            $stmt = $db->query($sql);
            $tables = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // 6. Đơn hàng hôm nay
            $sql = "SELECT COUNT(*) as total FROM customer_orders 
                    WHERE DATE(created_at) = CURDATE()";
            $stmt = $db->query($sql);
            $todayOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // 7. Đơn hàng đang xử lý (chưa thanh toán)
            $sql = "SELECT COUNT(*) as total FROM customer_orders 
                    WHERE status NOT IN ('paid', 'completed', 'cancelled')";
            $stmt = $db->query($sql);
            $activeOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // 8. Nguyên liệu sắp hết
            $sql = "SELECT COUNT(*) as total FROM ingredient i
                    LEFT JOIN inventory_stock s ON i.id = s.ingredient_id
                    WHERE COALESCE(s.quantity, 0) <= i.min_stock AND i.min_stock > 0";
            $stmt = $db->query($sql);
            $lowStock = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            echo json_encode([
                'success' => true,
                'stats' => [
                    'total_revenue' => floatval($revenue),
                    'today_revenue' => floatval($todayRevenue),
                    'menu_items' => intval($menuItems),
                    'ingredients' => intval($ingredients),
                    'tables' => intval($tables),
                    'today_orders' => intval($todayOrders),
                    'active_orders' => intval($activeOrders),
                    'low_stock' => intval($lowStock)
                ]
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    /**
     * API: Lấy danh sách bàn và đơn hàng
     */
    public function getTables() {
        header('Content-Type: application/json');
        
        try {
            $tables = $this->tableModel->getAll();
            
            // Lấy đơn hàng cho mỗi bàn
            foreach ($tables as &$table) {
                // Lấy đơn hàng đang active của bàn
                $sql = "SELECT o.*, 
                        COUNT(oi.id) as item_count,
                        SUM(oi.quantity) as total_items
                        FROM customer_orders o
                        LEFT JOIN customer_order_items oi ON o.id = oi.order_id
                        WHERE o.table_id = :table_id 
                        AND o.status IN ('pending', 'confirmed')
                        GROUP BY o.id
                        ORDER BY o.created_at DESC
                        LIMIT 1";
                
                $orders = $this->orderModel->query($sql, ['table_id' => $table['id']]);
                $table['current_order'] = $orders[0] ?? null;
                
                // Nếu có đơn hàng, lấy chi tiết món
                if ($table['current_order']) {
                    $table['current_order']['items'] = $this->orderModel->getOrderItems($table['current_order']['id']);
                }
            }
            
            echo json_encode(['success' => true, 'tables' => $tables]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    /**
     * API: Lấy menu items
     */
    public function getMenuItems() {
        header('Content-Type: application/json');
        
        try {
            $menuItems = $this->menuModel->getAll();
            echo json_encode(['success' => true, 'items' => $menuItems]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    /**
     * API: Thêm món vào đơn hàng
     */
    public function addItem() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            $tableId = $data['table_id'] ?? null;
            $menuItemId = $data['menu_item_id'] ?? null;
            $quantity = $data['quantity'] ?? 1;
            $note = $data['note'] ?? null;
            
            if (!$tableId || !$menuItemId) {
                echo json_encode(['success' => false, 'message' => 'Thiếu thông tin bàn hoặc món ăn']);
                return;
            }
            
            // Lấy thông tin món ăn
            $menuItem = $this->menuModel->getById($menuItemId);
            if (!$menuItem) {
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy món ăn']);
                return;
            }
            
            // Kiểm tra xem bàn có đơn hàng đang active không
            $sql = "SELECT * FROM customer_orders 
                    WHERE table_id = :table_id 
                    AND status IN ('pending', 'confirmed')
                    ORDER BY created_at DESC LIMIT 1";
            $orders = $this->orderModel->query($sql, ['table_id' => $tableId]);
            
            if (empty($orders)) {
                // Tạo đơn hàng mới
                $orderData = [
                    'table_id' => $tableId,
                    'customer_name' => 'Khách bàn ' . $tableId,
                    'status' => 'pending',
                    'note' => null,
                    'items' => [
                        [
                            'menu_item_id' => $menuItemId,
                            'quantity' => $quantity,
                            'price' => $menuItem['price'],
                            'note' => $note
                        ]
                    ]
                ];
                
                $result = $this->orderModel->create($orderData);
                
                // Cập nhật trạng thái bàn
                $this->tableModel->updateStatus($tableId, 'occupied');
                
                // Đảm bảo total_amount được tính đúng
                if ($result['success'] && isset($result['order_id'])) {
                    $sqlUpdateTotal = "UPDATE customer_orders 
                                    SET total_amount = (
                                        SELECT COALESCE(SUM(quantity * price), 0)
                                        FROM customer_order_items 
                                        WHERE order_id = :order_id
                                    )
                                    WHERE id = :order_id";
                    $this->orderModel->execute($sqlUpdateTotal, ['order_id' => $result['order_id']]);
                }
                
                echo json_encode($result);
            } else {
                // Thêm món vào đơn hàng hiện tại
                $orderId = $orders[0]['id'];
                
                // Kiểm tra món đã tồn tại trong đơn chưa
                $sqlCheck = "SELECT * FROM customer_order_items 
                            WHERE order_id = :order_id AND menu_item_id = :menu_item_id";
                $existingItems = $this->orderModel->query($sqlCheck, [
                    'order_id' => $orderId,
                    'menu_item_id' => $menuItemId
                ]);
                
                if (!empty($existingItems)) {
                    // Cập nhật số lượng
                    $sqlUpdate = "UPDATE customer_order_items 
                                SET quantity = quantity + :quantity 
                                WHERE order_id = :order_id AND menu_item_id = :menu_item_id";
                    $this->orderModel->execute($sqlUpdate, [
                        'quantity' => $quantity,
                        'order_id' => $orderId,
                        'menu_item_id' => $menuItemId
                    ]);
                } else {
                    // Thêm món mới
                    $sqlInsert = "INSERT INTO customer_order_items 
                                (order_id, menu_item_id, quantity, price, note) 
                                VALUES (:order_id, :menu_item_id, :quantity, :price, :note)";
                    $this->orderModel->execute($sqlInsert, [
                        'order_id' => $orderId,
                        'menu_item_id' => $menuItemId,
                        'quantity' => $quantity,
                        'price' => $menuItem['price'],
                        'note' => $note
                    ]);
                }
                
                // Cập nhật tổng tiền
                $sqlUpdateTotal = "UPDATE customer_orders 
                                SET total_amount = (
                                    SELECT SUM(quantity * price) 
                                    FROM customer_order_items 
                                    WHERE order_id = :order_id
                                )
                                WHERE id = :order_id";
                $this->orderModel->execute($sqlUpdateTotal, ['order_id' => $orderId]);
                
                echo json_encode(['success' => true, 'message' => 'Đã thêm món vào đơn hàng']);
            }
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    /**
     * API: Xóa món khỏi đơn hàng
     */
    public function removeItem() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $itemId = $data['item_id'] ?? null;
            
            if (!$itemId) {
                echo json_encode(['success' => false, 'message' => 'Thiếu thông tin món ăn']);
                return;
            }
            
            // Lấy order_id trước khi xóa
            $sqlGetOrder = "SELECT order_id FROM customer_order_items WHERE id = :id";
            $result = $this->orderModel->query($sqlGetOrder, ['id' => $itemId]);
            
            if (empty($result)) {
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy món ăn']);
                return;
            }
            
            $orderId = $result[0]['order_id'];
            
            // Xóa món
            $sql = "DELETE FROM customer_order_items WHERE id = :id";
            $this->orderModel->execute($sql, ['id' => $itemId]);
            
            // Cập nhật tổng tiền
            $sqlUpdateTotal = "UPDATE customer_orders 
                            SET total_amount = (
                                SELECT COALESCE(SUM(quantity * price), 0)
                                FROM customer_order_items 
                                WHERE order_id = :order_id
                            )
                            WHERE id = :order_id";
            $this->orderModel->execute($sqlUpdateTotal, ['order_id' => $orderId]);
            
            echo json_encode(['success' => true, 'message' => 'Đã xóa món khỏi đơn hàng']);
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    /**
     * API: Thanh toán đơn hàng
     */
    public function payOrder() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $orderId = $data['order_id'] ?? null;
            
            if (!$orderId) {
                echo json_encode(['success' => false, 'message' => 'Thiếu thông tin đơn hàng']);
                return;
            }
            
            // Lấy thông tin đơn hàng
            $order = $this->orderModel->getById($orderId);
            if (!$order) {
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy đơn hàng']);
                return;
            }
            
            // Cập nhật trạng thái đơn hàng thành paid
            $this->orderModel->updateStatus($orderId, 'paid');
            
            // Trả bàn về trạng thái free
            $this->tableModel->updateStatus($order['table_id'], 'free');
            
            echo json_encode([
                'success' => true, 
                'message' => 'Đã thanh toán đơn hàng thành công',
                'order' => $order
            ]);
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
