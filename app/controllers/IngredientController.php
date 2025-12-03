<?php
/**
 * Ingredient Controller (Admin)
 * Route: /admin/ingredient
 * Quản lý nguyên liệu
 */

require_once BASE_PATH . '/core/AdminController.php';
require_once BASE_PATH . '/app/models/Ingredient.php';

class IngredientController extends AdminController {
    
    private $ingredientModel;
    
    public function __construct() {
        parent::__construct();
        $this->ingredientModel = new Ingredient();
    }
    
    /**
     * Hiển thị danh sách nguyên liệu
     */
    public function index() {
        $data = [
            'user' => $this->currentUser,
            'title' => 'Quản lý Nguyên liệu',
            'page_title' => 'Nguyên liệu',
            'active_menu' => 'ingredient',
            'content_view' => BASE_PATH . '/app/views/ingredient/index.php'
        ];
        
        $this->layout('layouts/dashboard', $data);
    }
    
    /**
     * API: Lấy danh sách nguyên liệu (AJAX)
     */
    public function getData() {
        $search = $_GET['search'] ?? '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
        
        $ingredients = $this->ingredientModel->getAll($search, $page, $limit);
        $total = $this->ingredientModel->count($search);
        
        $this->jsonResponse([
            'success' => true,
            'data' => $ingredients,
            'pagination' => [
                'current_page' => $page,
                'total' => $total,
                'per_page' => $limit,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }
    
    /**
     * API: Lấy chi tiết nguyên liệu
     */
    public function show($id) {
        $ingredient = $this->ingredientModel->find($id);
        
        if (!$ingredient) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy nguyên liệu'
            ], 404);
        }
        
        $this->jsonResponse([
            'success' => true,
            'data' => $ingredient
        ]);
    }
    
    /**
     * API: Thêm nguyên liệu mới
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }
        
        $data = [
            'code' => $_POST['code'] ?? '',
            'name' => $_POST['name'] ?? '',
            'category' => $_POST['category'] ?? null,
            'unit' => $_POST['unit'] ?? null,
            'purchase_price' => $_POST['purchase_price'] ?? 0,
            'min_stock' => $_POST['min_stock'] ?? 0,
            'description' => $_POST['description'] ?? null,
            'main_supplier' => $_POST['main_supplier'] ?? null
        ];
        
        // Validate
        $errors = $this->ingredientModel->validate($data);
        if (!empty($errors)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $errors
            ], 422);
        }
        
        try {
            $id = $this->ingredientModel->create($data);
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Thêm nguyên liệu thành công',
                'data' => ['id' => $id]
            ]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Cập nhật nguyên liệu
     */
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }
        
        $ingredient = $this->ingredientModel->find($id);
        if (!$ingredient) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy nguyên liệu'
            ], 404);
        }
        
        $data = [
            'name' => $_POST['name'] ?? '',
            'category' => $_POST['category'] ?? null,
            'unit' => $_POST['unit'] ?? null,
            'purchase_price' => $_POST['purchase_price'] ?? 0,
            'min_stock' => $_POST['min_stock'] ?? 0,
            'description' => $_POST['description'] ?? null,
            'main_supplier' => $_POST['main_supplier'] ?? null
        ];
        
        // Validate (không validate code vì không cho sửa code)
        $errors = [];
        if (empty($data['name'])) {
            $errors['name'] = 'Tên nguyên liệu không được để trống';
        }
        
        if (!empty($errors)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $errors
            ], 422);
        }
        
        try {
            $this->ingredientModel->update($id, $data);
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Cập nhật nguyên liệu thành công'
            ]);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Xóa nguyên liệu
     */
    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
        }
        
        $ingredient = $this->ingredientModel->find($id);
        if (!$ingredient) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Không tìm thấy nguyên liệu'
            ], 404);
        }
        
        try {
            $result = $this->ingredientModel->delete($id);
            $this->jsonResponse($result, $result['success'] ? 200 : 400);
        } catch (Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * API: Lấy danh sách categories
     */
    public function getCategories() {
        $categories = $this->ingredientModel->getCategories();
        
        $this->jsonResponse([
            'success' => true,
            'data' => $categories
        ]);
    }
    
    /**
     * API: Lấy nguyên liệu tồn kho thấp
     */
    public function getLowStock() {
        $lowStock = $this->ingredientModel->getLowStock();
        
        $this->jsonResponse([
            'success' => true,
            'data' => $lowStock,
            'count' => count($lowStock)
        ]);
    }
}
