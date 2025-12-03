<?php
/**
 * CustomerOrder Model
 * Quản lý đơn hàng của khách (QR Order System)
 */

require_once BASE_PATH . '/core/Model.php';

class CustomerOrder extends Model {
    
    protected $table = 'customer_orders'; // Bảng mới cho khách scan QR
    
    /**
     * Lấy tất cả đơn hàng
     */
    public function getAll($limit = 100, $offset = 0) {
        $sql = "SELECT o.*, 
                t.table_number,
                t.capacity
                FROM {$this->table} o
                LEFT JOIN restaurant_table t ON o.table_id = t.id
                ORDER BY o.created_at DESC
                LIMIT :limit OFFSET :offset";
        return $this->query($sql, [
            'limit' => $limit,
            'offset' => $offset
        ]);
    }
    
    /**
     * Lấy đơn hàng theo ID
     */
    public function getById($id) {
        $sql = "SELECT o.*, 
                t.table_number,
                t.capacity
                FROM {$this->table} o
                LEFT JOIN restaurant_table t ON o.table_id = t.id
                WHERE o.id = :id";
        $result = $this->query($sql, ['id' => $id]);
        
        if (empty($result)) {
            return null;
        }
        
        $order = $result[0];
        
        // Lấy chi tiết đơn hàng
        $order['items'] = $this->getOrderItems($id);
        
        return $order;
    }
    
    /**
     * Lấy chi tiết món trong đơn hàng
     */
    public function getOrderItems($orderId) {
        $sql = "SELECT oi.*, 
                m.name as menu_name, 
                m.code as menu_code,
                m.description as menu_description
                FROM customer_order_items oi
                LEFT JOIN menu_item m ON oi.menu_item_id = m.id
                WHERE oi.order_id = :order_id
                ORDER BY oi.id ASC";
        return $this->query($sql, ['order_id' => $orderId]);
    }
    
    /**
     * Tạo đơn hàng mới (đơn giản - không xử lý nguyên liệu)
     */
    public function create($data) {
        $this->db->beginTransaction();
        
        try {
            // 1. Tính tổng tiền
            $totalAmount = 0;
            if (isset($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $totalAmount += floatval($item['price']) * intval($item['quantity']);
                }
            }
            
            // 2. Tạo đơn hàng
            $sql = "INSERT INTO {$this->table} 
                    (table_id, customer_name, status, total_amount, note, created_at) 
                    VALUES (:table_id, :customer_name, 'pending', :total_amount, :note, NOW())";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'table_id' => $data['table_id'],
                'customer_name' => $data['customer_name'],
                'total_amount' => $totalAmount,
                'note' => $data['note'] ?? null
            ]);
            
            $orderId = $this->db->lastInsertId();
            
            // 3. Thêm chi tiết đơn hàng
            $sqlDetail = "INSERT INTO customer_order_items 
                          (order_id, menu_item_id, quantity, price, note) 
                          VALUES (:order_id, :menu_item_id, :quantity, :price, :note)";
            $stmtDetail = $this->db->prepare($sqlDetail);
            
            foreach ($data['items'] as $item) {
                $stmtDetail->execute([
                    'order_id' => $orderId,
                    'menu_item_id' => $item['menu_item_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'note' => $item['note'] ?? null
                ]);
            }
            
            $this->db->commit();
            return ['success' => true, 'order_id' => $orderId];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Create order error: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * Cập nhật trạng thái đơn hàng
     */
    public function updateStatus($id, $status) {
        $sql = "UPDATE {$this->table} SET status = :status, updated_at = NOW() WHERE id = :id";
        return $this->execute($sql, ['id' => $id, 'status' => $status]);
    }
}
