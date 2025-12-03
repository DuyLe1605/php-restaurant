<?php
/**
 * Category Model
 * Quản lý danh mục nguyên liệu
 */
class Category extends Model {
    protected $table = 'category';
    
    /**
     * Lấy tất cả danh mục
     */
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY name ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Lấy danh mục theo ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        return $this->db->query($sql, [$id])->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Lấy danh mục theo code
     */
    public function getByCode($code) {
        $sql = "SELECT * FROM {$this->table} WHERE code = ?";
        return $this->db->query($sql, [$code])->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Tạo danh mục mới
     */
    public function create($data) {
        // Kiểm tra code đã tồn tại chưa
        if ($this->getByCode($data['code'])) {
            return ['success' => false, 'message' => 'Mã danh mục đã tồn tại'];
        }
        
        $sql = "INSERT INTO {$this->table} (code, name, description) VALUES (?, ?, ?)";
        $result = $this->db->query($sql, [
            $data['code'],
            $data['name'],
            $data['description'] ?? null
        ]);
        
        if ($result) {
            return [
                'success' => true, 
                'message' => 'Tạo danh mục thành công',
                'id' => $this->db->lastInsertId()
            ];
        }
        
        return ['success' => false, 'message' => 'Tạo danh mục thất bại'];
    }
    
    /**
     * Cập nhật danh mục
     */
    public function update($id, $data) {
        // Kiểm tra code trùng (ngoại trừ chính nó)
        $existing = $this->getByCode($data['code']);
        if ($existing && $existing['id'] != $id) {
            return ['success' => false, 'message' => 'Mã danh mục đã tồn tại'];
        }
        
        $sql = "UPDATE {$this->table} SET code = ?, name = ?, description = ? WHERE id = ?";
        $result = $this->db->query($sql, [
            $data['code'],
            $data['name'],
            $data['description'] ?? null,
            $id
        ]);
        
        return $result 
            ? ['success' => true, 'message' => 'Cập nhật danh mục thành công']
            : ['success' => false, 'message' => 'Cập nhật danh mục thất bại'];
    }
    
    /**
     * Xóa danh mục
     */
    public function delete($id) {
        // Kiểm tra xem có nguyên liệu nào đang dùng danh mục này không
        $sql = "SELECT COUNT(*) as count FROM ingredient WHERE category_id = ?";
        $result = $this->db->query($sql, [$id])->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            return [
                'success' => false, 
                'message' => 'Không thể xóa danh mục đang được sử dụng bởi ' . $result['count'] . ' nguyên liệu'
            ];
        }
        
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $result = $this->db->query($sql, [$id]);
        
        return $result 
            ? ['success' => true, 'message' => 'Xóa danh mục thành công']
            : ['success' => false, 'message' => 'Xóa danh mục thất bại'];
    }
    
    /**
     * Đếm số nguyên liệu theo danh mục
     */
    public function countIngredients($categoryId) {
        $sql = "SELECT COUNT(*) as count FROM ingredient WHERE category_id = ?";
        $result = $this->db->query($sql, [$categoryId])->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
    
    /**
     * Lấy danh sách danh mục kèm số lượng nguyên liệu
     */
    public function getAllWithCount() {
        $sql = "SELECT c.*, COUNT(i.id) as ingredient_count 
                FROM {$this->table} c 
                LEFT JOIN ingredient i ON c.id = i.category_id 
                GROUP BY c.id 
                ORDER BY c.name ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
