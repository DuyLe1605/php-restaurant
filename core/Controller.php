<?php
/**
 * Base Controller
 */

class Controller {
    
    /**
     * Load model
     */
    public function model($model) {
        $modelFile = BASE_PATH . '/app/models/' . $model . '.php';
        
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        }
        
        die("Model $model not found");
    }
    
    /**
     * Load view
     */
    public function view($view, $data = []) {
        extract($data);
        
        $viewFile = BASE_PATH . '/app/views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View $view not found");
        }
    }
    
    /**
     * Load layout with content view
     */
    public function layout($layout, $data = []) {
        extract($data);
        
        $layoutFile = BASE_PATH . '/app/views/' . $layout . '.php';
        
        if (file_exists($layoutFile)) {
            require_once $layoutFile;
        } else {
            die("Layout $layout not found");
        }
    }
    
    /**
     * JSON response
     */
    public function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Alias for json() method
     */
    public function jsonResponse($data, $statusCode = 200) {
        return $this->json($data, $statusCode);
    }
    
    /**
     * Redirect
     */
    public function redirect($url) {
        header('Location: ' . BASE_URL . '/' . $url);
        exit;
    }
    
    /**
     * Check if request is AJAX
     */
    public function isAjax() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Get POST data
     */
    public function getPost($key = null, $default = null) {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Get GET data
     */
    public function getGet($key = null, $default = null) {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }
    
    /**
     * Validate required fields
     */
    public function validateRequired($data, $fields) {
        $errors = [];
        
        foreach ($fields as $field) {
            if (empty($data[$field])) {
                $errors[$field] = "Trường $field là bắt buộc";
            }
        }
        
        return $errors;
    }
    
    /**
     * Require authentication - redirect to login if not authenticated
     */
    public function requireAuth($allowedRoles = []) {
        require_once BASE_PATH . '/helpers/JWT.php';
        
        $user = JWT::getCurrentUser();
        
        if (!$user) {
            // Not logged in
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Vui lòng đăng nhập'], 401);
            } else {
                $this->redirect('auth/login');
            }
            return;
        }
        
        // Check role if specified
        if (!empty($allowedRoles) && !in_array($user['role'], $allowedRoles)) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Bạn không có quyền truy cập'], 403);
            } else {
                die('Access Denied: Bạn không có quyền truy cập trang này.');
            }
            return;
        }
        
        return $user;
    }
}
