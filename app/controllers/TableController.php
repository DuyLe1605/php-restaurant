<?php
/**
 * Table Controller (Admin)
 * Route: /admin/table
 * Quản lý bàn ăn và QR code
 */

require_once BASE_PATH . '/core/AdminController.php';
require_once BASE_PATH . '/app/models/Table.php';
require_once BASE_PATH . '/config/database.php';

class TableController extends AdminController {
    
    private $tableModel;
    
    public function __construct() {
        parent::__construct();
        $this->tableModel = new Table();
    }
    
    /**
     * Hiển thị danh sách bàn
     */
    public function index() {
        $data = [
            'user' => $this->currentUser,
            'title' => 'Quản lý Bàn ăn',
            'page_title' => 'Bàn ăn',
            'active_menu' => 'table',
            'content_view' => BASE_PATH . '/app/views/table/index.php'
        ];
        
        $this->layout('layouts/dashboard', $data);
    }
    
    /**
     * API: Lấy danh sách bàn
     */
    public function getData() {
        $tables = $this->tableModel->getAll();
        
        $this->jsonResponse([
            'success' => true,
            'data' => $tables
        ]);
    }
    
    /**
     * API: Lấy thông tin chi tiết bàn
     */
    public function show($id) {
        $table = $this->tableModel->getById($id);
        
        if ($table) {
            $this->jsonResponse([
                'success' => true,
                'data' => $table
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy bàn'
            ], 404);
        }
    }
    
    /**
     * API: Tạo bàn mới (tự động tạo QR code)
     */
    public function store() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
                return;
            }
            
            $tableNumber = $_POST['table_number'] ?? '';
            $capacity = (int)($_POST['capacity'] ?? 4);
            
            if (empty($tableNumber)) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Vui lòng nhập số bàn'
                ], 400);
                return;
            }
            
            $data = [
                'table_number' => $tableNumber,
                'capacity' => $capacity
            ];
            
            $result = $this->tableModel->create($data);
            
            if ($result) {
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Tạo bàn thành công (QR code đã được tạo tự động)'
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Tạo bàn thất bại'
                ]);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Cập nhật thông tin bàn
     */
    public function update($id) {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
                return;
            }
            
            $tableNumber = $_POST['table_number'] ?? '';
            $capacity = (int)($_POST['capacity'] ?? 4);
            
            if (empty($tableNumber)) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Vui lòng nhập số bàn'
                ], 400);
                return;
            }
            
            $sql = "UPDATE restaurant_table 
                    SET table_number = ?, capacity = ? 
                    WHERE id = ?";
            
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$tableNumber, $capacity, $id]);
            
            if ($result) {
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Cập nhật bàn thành công'
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Cập nhật bàn thất bại'
                ]);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Xóa bàn
     */
    public function delete($id) {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
                return;
            }
            
            $result = $this->tableModel->delete($id);
            
            if ($result) {
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Xóa bàn thành công'
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Xóa bàn thất bại'
                ]);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Regenerate QR code cho bàn
     */
    public function regenerateQr($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        $newToken = $this->tableModel->regenerateQrToken($id);
        
        if ($newToken) {
            // Lấy lại thông tin bàn
            $table = $this->tableModel->getById($id);
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Tạo lại mã QR thành công',
                'qr_token' => $newToken,
                'qr_url' => BASE_URL . '/customer-order/scan/' . $newToken,
                'table' => $table
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Tạo lại mã QR thất bại'
            ]);
        }
    }
    
    /**
     * API: Lấy danh sách đơn hàng của bàn
     */
    public function getOrders($tableId) {
        try {
            $db = Database::getInstance()->getConnection();
            
            // Lấy thông tin bàn
            $table = $this->tableModel->getById($tableId);
            
            if (!$table) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Không tìm thấy bàn'
                ], 404);
                return;
            }
            
            // Lấy tất cả đơn hàng của bàn (chưa hoàn thành)
            $sql = "SELECT 
                        co.id,
                        co.customer_name,
                        co.status,
                        co.total_amount,
                        co.note,
                        co.payment_time,
                        co.created_at,
                        co.updated_at,
                        COUNT(coi.id) as total_items
                    FROM customer_orders co
                    LEFT JOIN customer_order_items coi ON co.id = coi.order_id
                    WHERE co.table_id = ? AND co.status NOT IN ('completed', 'cancelled')
                    GROUP BY co.id
                    ORDER BY co.created_at DESC";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([$tableId]);
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Lấy chi tiết từng đơn hàng
            foreach ($orders as &$order) {
                $sql = "SELECT 
                            coi.*,
                            mi.name as menu_name,
                            mi.code as menu_code
                        FROM customer_order_items coi
                        JOIN menu_item mi ON coi.menu_item_id = mi.id
                        WHERE coi.order_id = ?
                        ORDER BY coi.id";
                
                $stmt = $db->prepare($sql);
                $stmt->execute([$order['id']]);
                $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            
            $this->jsonResponse([
                'success' => true,
                'table' => $table,
                'orders' => $orders,
                'total_orders' => count($orders)
            ]);
            
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Cập nhật trạng thái bàn
     */
    public function updateStatus($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        $status = $_POST['status'] ?? '';
        
        if (!in_array($status, ['free', 'occupied'])) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Trạng thái không hợp lệ'
            ], 400);
            return;
        }
        
        $result = $this->tableModel->updateStatus($id, $status);
        
        if ($result) {
            $this->jsonResponse([
                'success' => true,
                'message' => 'Cập nhật trạng thái thành công'
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Cập nhật trạng thái thất bại'
            ]);
        }
    }
}
