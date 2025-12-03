<?php
/**
 * Admin Base Controller
 * Tất cả controller cho admin routes (/admin/*) phải extend class này
 * Tự động kiểm tra JWT authentication
 */

require_once BASE_PATH . '/helpers/JWT.php';

class AdminController extends Controller {
    
    protected $currentUser = null;
    
    public function __construct() {
        $this->requireAuth();
    }
    
    /**
     * Kiểm tra authentication
     * Redirect về login nếu chưa đăng nhập
     */
    public function requireAuth($allowedRoles = []) {
        $this->currentUser = JWT::getCurrentUser();
        
        if (!$this->currentUser) {
            // Chưa đăng nhập
            if ($this->isAjaxRequest()) {
                // Ajax request - trả về JSON
                http_response_code(401);
                echo json_encode([
                    'success' => false,
                    'message' => 'Unauthorized. Please login.'
                ]);
                exit;
            } else {
                // Normal request - redirect về login
                header('Location: ' . BASE_URL . '/auth/login');
                exit;
            }
        }
        
        // Kiểm tra role (chỉ cho phép admin và manager)
        if (!in_array($this->currentUser['role'], ['admin', 'manager'])) {
            http_response_code(403);
            if ($this->isAjaxRequest()) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Forbidden. You do not have permission to access this resource.'
                ]);
            } else {
                echo "Access Denied. Admin or Manager role required.";
            }
            exit;
        }
    }
    
    /**
     * Kiểm tra xem có phải Ajax request không
     */
    protected function isAjaxRequest() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }
    
    /**
     * Kiểm tra quyền admin
     */
    protected function requireAdmin() {
        if ($this->currentUser['role'] !== 'admin') {
            http_response_code(403);
            if ($this->isAjaxRequest()) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Admin role required.'
                ]);
            } else {
                echo "Access Denied. Admin role required.";
            }
            exit;
        }
    }
    
    /**
     * Trả về JSON response
     */
    public function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
