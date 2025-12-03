<?php
/**
 * MenuItem Controller (Admin)
 * Route: /admin/menuitem
 * Quản lý món ăn
 */

require_once BASE_PATH . '/core/AdminController.php';
require_once BASE_PATH . '/app/models/MenuItem.php';
require_once BASE_PATH . '/app/models/Ingredient.php';
require_once BASE_PATH . '/config/database.php';

class MenuitemController extends AdminController {
    
    private $menuItemModel;
    private $ingredientModel;
    
    public function __construct() {
        parent::__construct();
        $this->menuItemModel = new MenuItem();
        $this->ingredientModel = new Ingredient();
    }
    
    public function index() {
        $data = [
            'user' => $this->currentUser,
            'title' => 'Quản lý Món ăn',
            'page_title' => 'Món ăn',
            'active_menu' => 'menuitem',
            'content_view' => BASE_PATH . '/app/views/menuitem/index.php'
        ];
        
        $this->layout('layouts/dashboard', $data);
    }
    
    public function getData() {
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        try {
            $db = Database::getInstance()->getConnection();
            
            $where = [];
            $params = [];
            
            if ($search) {
                $where[] = "(name LIKE ? OR code LIKE ? OR description LIKE ?)";
                $params[] = "%{$search}%";
                $params[] = "%{$search}%";
                $params[] = "%{$search}%";
            }
            
            if ($category) {
                $where[] = "category = ?";
                $params[] = $category;
            }
            
            $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
            
            $sql = "SELECT COUNT(*) as total FROM menu_item $whereClause";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            $sql = "SELECT * FROM menu_item $whereClause ORDER BY id DESC LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $this->jsonResponse([
                'success' => true,
                'data' => $items,
                'pagination' => [
                    'current_page' => $page,
                    'total' => $total,
                    'per_page' => $limit,
                    'total_pages' => ceil($total / $limit)
                ]
            ]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function show($id) {
        try {
            $item = $this->menuItemModel->getById($id);
            
            if ($item) {
                $this->jsonResponse([
                    'success' => true,
                    'data' => $item
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Không tìm thấy món ăn'
                ], 404);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        try {
            $data = [
                'code' => $_POST['code'] ?? '',
                'name' => $_POST['name'] ?? '',
                'category' => $_POST['category'] ?? null,
                'price' => $_POST['price'] ?? 0,
                'description' => $_POST['description'] ?? null,
                'available' => isset($_POST['available']) ? (int)$_POST['available'] : 1
            ];
            
            if (empty($data['code']) || empty($data['name']) || empty($data['price'])) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Vui lòng nhập đầy đủ thông tin'
                ], 400);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            $sql = "INSERT INTO menu_item (code, name, category, price, description, available) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([
                $data['code'],
                $data['name'],
                $data['category'],
                $data['price'],
                $data['description'],
                $data['available']
            ]);
            
            if ($result) {
                $menuId = $db->lastInsertId();
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Thêm món ăn thành công',
                    'menu_id' => $menuId
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Thêm món ăn thất bại'
                ], 500);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        try {
            $data = [
                'code' => $_POST['code'] ?? '',
                'name' => $_POST['name'] ?? '',
                'category' => $_POST['category'] ?? null,
                'price' => $_POST['price'] ?? 0,
                'description' => $_POST['description'] ?? null,
                'available' => isset($_POST['available']) ? (int)$_POST['available'] : 1
            ];
            
            if (empty($data['code']) || empty($data['name']) || empty($data['price'])) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Vui lòng nhập đầy đủ thông tin'
                ], 400);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            
            $sql = "UPDATE menu_item 
                    SET code = ?, name = ?, category = ?, price = ?, description = ?, available = ?
                    WHERE id = ?";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([
                $data['code'],
                $data['name'],
                $data['category'],
                $data['price'],
                $data['description'],
                $data['available'],
                $id
            ]);
            
            if ($result) {
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Cập nhật món ăn thành công'
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Cập nhật món ăn thất bại'
                ], 500);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "DELETE FROM menu_item WHERE id = ?";
            $stmt = $db->prepare($sql);
            $result = $stmt->execute([$id]);
            
            if ($result) {
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Xóa món ăn thành công'
                ]);
            } else {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Xóa món ăn thất bại'
                ], 500);
            }
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function getCategories() {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT DISTINCT category FROM menu_item WHERE category IS NOT NULL AND category != '' ORDER BY category";
            $stmt = $db->query($sql);
            $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            $this->jsonResponse([
                'success' => true,
                'data' => $categories
            ]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Lấy danh sách nguyên liệu
     */
    public function getIngredients() {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT i.*, 
                    COALESCE(s.quantity, 0) as stock_quantity
                    FROM ingredient i
                    LEFT JOIN inventory_stock s ON i.id = s.ingredient_id
                    ORDER BY i.name ASC";
            $stmt = $db->query($sql);
            $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $this->jsonResponse([
                'success' => true,
                'data' => $ingredients
            ]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Lấy công thức của món ăn
     */
    public function getRecipe($menuId) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT r.*, 
                    i.name as ingredient_name,
                    i.unit,
                    i.code as ingredient_code,
                    COALESCE(s.quantity, 0) as stock_quantity
                    FROM recipe r
                    JOIN ingredient i ON r.ingredient_id = i.id
                    LEFT JOIN inventory_stock s ON i.id = s.ingredient_id
                    WHERE r.menu_id = ?
                    ORDER BY i.name";
            $stmt = $db->prepare($sql);
            $stmt->execute([$menuId]);
            $recipe = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $this->jsonResponse([
                'success' => true,
                'data' => $recipe
            ]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Cập nhật công thức món ăn
     */
    public function updateRecipe($menuId) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }
        
        try {
            $recipeData = json_decode(file_get_contents('php://input'), true);
            
            if (!is_array($recipeData)) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Dữ liệu không hợp lệ'
                ], 400);
                return;
            }
            
            $db = Database::getInstance()->getConnection();
            $db->beginTransaction();
            
            try {
                // Xóa công thức cũ
                $sql = "DELETE FROM recipe WHERE menu_id = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$menuId]);
                
                // Thêm công thức mới
                if (!empty($recipeData)) {
                    $sql = "INSERT INTO recipe (menu_id, ingredient_id, qty) VALUES (?, ?, ?)";
                    $stmt = $db->prepare($sql);
                    
                    foreach ($recipeData as $item) {
                        $stmt->execute([
                            $menuId,
                            $item['ingredient_id'],
                            $item['qty']
                        ]);
                    }
                }
                
                $db->commit();
                
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Cập nhật công thức thành công'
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
     * API: Kiểm tra xem có đủ nguyên liệu để làm món không
     */
    public function checkIngredientAvailability($menuId) {
        try {
            $quantity = (int)($_GET['quantity'] ?? 1);
            
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT r.*, 
                    i.name as ingredient_name,
                    i.unit,
                    COALESCE(s.quantity, 0) as stock_quantity,
                    (r.qty * ?) as required_quantity,
                    CASE 
                        WHEN COALESCE(s.quantity, 0) >= (r.qty * ?) THEN 1
                        ELSE 0
                    END as is_available
                    FROM recipe r
                    JOIN ingredient i ON r.ingredient_id = i.id
                    LEFT JOIN inventory_stock s ON i.id = s.ingredient_id
                    WHERE r.menu_id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$quantity, $quantity, $menuId]);
            $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $allAvailable = true;
            foreach ($ingredients as $ing) {
                if ($ing['is_available'] == 0) {
                    $allAvailable = false;
                    break;
                }
            }
            
            $this->jsonResponse([
                'success' => true,
                'available' => $allAvailable,
                'ingredients' => $ingredients
            ]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }
}
