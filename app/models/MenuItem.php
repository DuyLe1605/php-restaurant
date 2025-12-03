<?php
/**
 * MenuItem Model
 */

require_once BASE_PATH . '/core/Model.php';

class MenuItem extends Model {
    
    protected $table = 'menu_item';
    
    /**
     * Lấy tất cả món ăn
     */
    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY name ASC";
        return $this->query($sql);
    }
    
    /**
     * Lấy món ăn theo ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $result = $this->query($sql, ['id' => $id]);
        return $result[0] ?? null;
    }
    
    /**
     * Lấy món ăn theo code
     */
    public function getByCode($code) {
        $sql = "SELECT * FROM {$this->table} WHERE code = :code";
        $result = $this->query($sql, ['code' => $code]);
        return $result[0] ?? null;
    }
    
    /**
     * Tìm kiếm món ăn
     */
    public function search($keyword) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE name LIKE :keyword OR code LIKE :keyword 
                ORDER BY name ASC";
        return $this->query($sql, ['keyword' => "%{$keyword}%"]);
    }
    
    /**
     * Thêm món ăn mới
     */
    public function create($data) {
        $sql = "INSERT INTO {$this->table} (code, name, price, description) 
                VALUES (:code, :name, :price, :description)";
        return $this->execute($sql, $data);
    }
    
    /**
     * Cập nhật món ăn
     */
    public function update($id, $data) {
        $sql = "UPDATE {$this->table} 
                SET name = :name, price = :price, description = :description 
                WHERE id = :id";
        $data['id'] = $id;
        return $this->execute($sql, $data);
    }
    
    /**
     * Xóa món ăn
     */
    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        return $this->execute($sql, ['id' => $id]);
    }
}
