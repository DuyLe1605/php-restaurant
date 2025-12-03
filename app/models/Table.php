<?php
/**
 * Table Model (Restaurant Table)
 */

require_once BASE_PATH . '/core/Model.php';

class Table extends Model {
    
    protected $table = 'restaurant_table';
    
    /**
     * Lấy tất cả bàn
     */
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY table_number ASC";
        return $this->query($sql);
    }
    
    /**
     * Lấy bàn theo ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $result = $this->query($sql, ['id' => $id]);
        return $result[0] ?? null;
    }
    
    /**
     * Lấy danh sách bàn trống với đủ chỗ
     */
    public function getFreeTables($minCapacity = null) {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'free'";
        $params = [];
        
        if ($minCapacity) {
            $sql .= " AND capacity >= :capacity";
            $params['capacity'] = $minCapacity;
        }
        
        $sql .= " ORDER BY table_number ASC";
        return $this->query($sql, $params);
    }
    
    /**
     * Lấy bàn theo trạng thái
     */
    public function getByStatus($status) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE status = :status 
                ORDER BY table_number ASC";
        return $this->query($sql, ['status' => $status]);
    }
    
    /**
     * Cập nhật trạng thái bàn
     */
    public function updateStatus($id, $status) {
        $validStatuses = ['free', 'occupied'];
        if (!in_array($status, $validStatuses)) {
            return false;
        }
        
        $sql = "UPDATE {$this->table} 
                SET status = ? 
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$status, $id]);
    }
    
    /**
     * Đặt bàn (chuyển sang occupied)
     */
    public function occupy($id) {
        return $this->updateStatus($id, 'occupied');
    }
    
    /**
     * Trả bàn (chuyển sang free)
     */
    public function free($id) {
        return $this->updateStatus($id, 'free');
    }
    
    /**
     * Kiểm tra bàn có đủ chỗ không
     */
    public function hasCapacity($id, $customerCount) {
        $table = $this->getById($id);
        return $table && $table['capacity'] >= $customerCount;
    }
    
    /**
     * Lấy bàn theo QR token
     */
    public function getByQrToken($qrToken) {
        $sql = "SELECT * FROM {$this->table} WHERE qr_token = :qr_token";
        $result = $this->query($sql, ['qr_token' => $qrToken]);
        return $result[0] ?? null;
    }
    
    /**
     * Generate QR token mới cho bàn
     */
    public function generateQrToken($id) {
        $token = 'TABLE-' . strtoupper(substr(md5(uniqid($id, true)), 0, 16));
        
        $sql = "UPDATE {$this->table} 
                SET qr_token = ?,
                    qr_generated_at = NOW(),
                    qr_regenerate_count = qr_regenerate_count + 1
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$token, $id]);
        
        return $token;
    }
    
    /**
     * Regenerate QR token (khi muốn đổi mã mới)
     */
    public function regenerateQrToken($id) {
        return $this->generateQrToken($id);
    }
    
    /**
     * Thêm bàn mới
     */
    public function create($data) {
        // Generate QR token ngay khi tạo bàn
        $qrToken = 'TABLE-' . strtoupper(substr(md5(uniqid(time(), true)), 0, 16));
        
        $sql = "INSERT INTO {$this->table} (table_number, capacity, status, qr_token, qr_generated_at) 
                VALUES (?, ?, 'free', ?, NOW())";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['table_number'],
            $data['capacity'] ?? 4,
            $qrToken
        ]);
    }
    
    /**
     * Xóa bàn
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }
}
