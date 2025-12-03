<?php
/**
 * Ingredient Model
 * Quản lý nguyên liệu
 */

require_once BASE_PATH . '/core/Model.php';

class Ingredient extends Model {
    
    protected $table = 'ingredient';
    
    /**
     * Lấy tất cả nguyên liệu với phân trang và tìm kiếm
     */
    public function getAll($search = '', $page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        
        $sql = "SELECT i.*, 
                c.name as category_name,
                COALESCE(s.quantity, 0) as stock_quantity,
                CASE 
                    WHEN COALESCE(s.quantity, 0) <= i.min_stock THEN 'low'
                    ELSE 'normal'
                END as stock_status
                FROM ingredient i
                LEFT JOIN category c ON i.category_id = c.id
                LEFT JOIN inventory_stock s ON i.id = s.ingredient_id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (i.name LIKE ? OR i.code LIKE ? OR c.name LIKE ?)";
            $searchParam = "%{$search}%";
            $params = [$searchParam, $searchParam, $searchParam];
        }
        
        $sql .= " ORDER BY i.name ASC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        return $this->query($sql, $params);
    }
    
    /**
     * Đếm tổng số nguyên liệu
     */
    public function count($search = '') {
        $sql = "SELECT COUNT(*) as total 
                FROM ingredient i
                LEFT JOIN category c ON i.category_id = c.id
                WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (i.name LIKE ? OR i.code LIKE ? OR c.name LIKE ?)";
            $searchParam = "%{$search}%";
            $params = [$searchParam, $searchParam, $searchParam];
        }
        
        $result = $this->query($sql, $params);
        return $result[0]['total'] ?? 0;
    }
    
    /**
     * Lấy một nguyên liệu theo ID
     */
    public function find($id) {
        $sql = "SELECT i.*, 
                c.name as category_name,
                COALESCE(s.quantity, 0) as stock_quantity
                FROM ingredient i
                LEFT JOIN category c ON i.category_id = c.id
                LEFT JOIN inventory_stock s ON i.id = s.ingredient_id
                WHERE i.id = ?";
        
        $result = $this->query($sql, [$id]);
        return $result[0] ?? null;
    }
    
    /**
     * Lấy nguyên liệu theo code
     */
    public function findByCode($code) {
        $sql = "SELECT * FROM ingredient WHERE code = ?";
        $result = $this->query($sql, [$code]);
        return $result[0] ?? null;
    }
    
    /**
     * Tạo nguyên liệu mới
     */
    public function create($data) {
        $sql = "INSERT INTO ingredient (code, name, category_id, unit, purchase_price, min_stock, description, main_supplier) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['code'],
            $data['name'],
            $data['category_id'],
            $data['unit'] ?? null,
            $data['purchase_price'] ?? 0,
            $data['min_stock'] ?? 0,
            $data['description'] ?? null,
            $data['main_supplier'] ?? null
        ];
        
        $this->query($sql, $params);
        $id = $this->db->lastInsertId();
        
        // Tạo record trong inventory_stock
        if ($id) {
            $this->query("INSERT INTO inventory_stock (ingredient_id, quantity) VALUES (?, 0)", [$id]);
        }
        
        return $id;
    }
    
    /**
     * Cập nhật nguyên liệu
     */
    public function update($id, $data) {
        $sql = "UPDATE ingredient 
                SET name = ?, 
                    category_id = ?, 
                    unit = ?, 
                    purchase_price = ?, 
                    min_stock = ?, 
                    description = ?,
                    main_supplier = ?
                WHERE id = ?";
        
        $params = [
            $data['name'],
            $data['category_id'],
            $data['unit'] ?? null,
            $data['purchase_price'] ?? 0,
            $data['min_stock'] ?? 0,
            $data['description'] ?? null,
            $data['main_supplier'] ?? null,
            $id
        ];
        
        return $this->query($sql, $params);
    }
    
    /**
     * Xóa nguyên liệu
     */
    public function delete($id) {
        // Kiểm tra xem có được sử dụng trong recipe không
        $check = $this->query("SELECT COUNT(*) as count FROM recipe WHERE ingredient_id = ?", [$id]);
        
        if ($check[0]['count'] > 0) {
            return [
                'success' => false,
                'message' => 'Không thể xóa nguyên liệu đang được sử dụng trong công thức món ăn'
            ];
        }
        
        // Xóa inventory_stock trước
        $this->query("DELETE FROM inventory_stock WHERE ingredient_id = ?", [$id]);
        
        // Xóa ingredient
        $this->query("DELETE FROM ingredient WHERE id = ?", [$id]);
        
        return [
            'success' => true,
            'message' => 'Xóa nguyên liệu thành công'
        ];
    }
    
    /**
     * Lấy danh sách nguyên liệu tồn kho thấp
     */
    public function getLowStock() {
        $sql = "SELECT i.*, 
                c.name as category_name,
                COALESCE(s.quantity, 0) as stock_quantity
                FROM ingredient i
                LEFT JOIN category c ON i.category_id = c.id
                LEFT JOIN inventory_stock s ON i.id = s.ingredient_id
                WHERE COALESCE(s.quantity, 0) <= i.min_stock
                ORDER BY (COALESCE(s.quantity, 0) - i.min_stock) ASC";
        
        return $this->query($sql);
    }
    
    /**
     * Lấy danh sách categories từ ingredient (DEPRECATED - sử dụng Category model)
     */
    public function getCategories() {
        $sql = "SELECT DISTINCT i.category_id, c.code, c.name 
                FROM ingredient i
                INNER JOIN category c ON i.category_id = c.id
                WHERE c.name IS NOT NULL
                ORDER BY c.name";
        return $this->query($sql);
    }
    
    /**
     * Validate dữ liệu
     */
    public function validate($data, $id = null) {
        $errors = [];
        
        // Code bắt buộc và unique
        if (empty($data['code'])) {
            $errors['code'] = 'Mã nguyên liệu không được để trống';
        } else {
            $existing = $this->findByCode($data['code']);
            if ($existing && (!$id || $existing['id'] != $id)) {
                $errors['code'] = 'Mã nguyên liệu đã tồn tại';
            }
        }
        
        // Name bắt buộc
        if (empty($data['name'])) {
            $errors['name'] = 'Tên nguyên liệu không được để trống';
        }
        
        // Purchase price phải là số >= 0
        if (isset($data['purchase_price']) && (!is_numeric($data['purchase_price']) || $data['purchase_price'] < 0)) {
            $errors['purchase_price'] = 'Giá mua phải là số không âm';
        }
        
        // Min stock phải là số nguyên >= 0
        if (isset($data['min_stock']) && (!is_numeric($data['min_stock']) || $data['min_stock'] < 0)) {
            $errors['min_stock'] = 'Tồn kho tối thiểu phải là số không âm';
        }
        
        return $errors;
    }
}
