<?php
/**
 * Core App Class - MVC Router
 * Hỗ trợ /admin/* routes cho các trang yêu cầu đăng nhập
 */

class App {
    
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];
    protected $isAdminRoute = false;
    
    public function __construct() {
        $url = $this->parseUrl();
        
        // Debug logging (comment out sau khi fix)
        // error_log("Original URL: " . print_r($url, true));
        
        // Kiểm tra xem có phải admin route không (/admin/*)
        if (isset($url[0]) && $url[0] === 'admin') {
            $this->isAdminRoute = true;
            unset($url[0]);
            $url = array_values($url); // Re-index array
            
            // Debug
            // error_log("Admin route detected. Remaining URL: " . print_r($url, true));
        }
        
        // Xử lý đặc biệt cho customer-order route (customer-order/scan/xxx)
        // Đây là route công khai, KHÔNG yêu cầu admin auth
        if (isset($url[0]) && $url[0] === 'customer-order') {
            $this->controller = 'CustomerOrderController';
            $this->isAdminRoute = false; // Đảm bảo không check auth
            unset($url[0]);
            $url = array_values($url);
        }
        // Check controller
        else if (isset($url[0])) {
            $controllerName = ucfirst($url[0]) . 'Controller';
            $controllerFile = BASE_PATH . '/app/controllers/' . $controllerName . '.php';
            
            // Debug
            // error_log("Checking controller: $controllerName at $controllerFile");
            
            if (file_exists($controllerFile)) {
                $this->controller = $controllerName;
                unset($url[0]);
                $url = array_values($url);
            }
        } else if ($this->isAdminRoute) {
            // Nếu là /admin mà không có controller => mặc định là dashboard
            $this->controller = 'DashboardController';
        }
        
        // Require controller
        $controllerFile = BASE_PATH . '/app/controllers/' . $this->controller . '.php';
        
        if (!file_exists($controllerFile)) {
            // Controller không tồn tại
            die("Error: Controller file not found: $controllerFile");
        }
        
        require_once $controllerFile;
        $this->controller = new $this->controller;
        
        // Nếu là admin route, kiểm tra authentication
        if ($this->isAdminRoute && method_exists($this->controller, 'requireAuth')) {
            $this->controller->requireAuth();
        }
        
        // Check method
        if (isset($url[0])) {
            if (method_exists($this->controller, $url[0])) {
                $this->method = $url[0];
                unset($url[0]);
            }
        }
        
        // Debug
        // error_log("Final controller: " . get_class($this->controller));
        // error_log("Final method: " . $this->method);
        // error_log("Final params: " . print_r($url, true));
        
        // Kiểm tra method có tồn tại không
        if (!method_exists($this->controller, $this->method)) {
            die("Error: Method '{$this->method}' does not exist in controller " . get_class($this->controller));
        }
        
        // Get params
        $this->params = $url ? array_values($url) : [];
        
        // Call method with params
        call_user_func_array([$this->controller, $this->method], $this->params);
    }
    
    private function parseUrl() {
        if (isset($_GET['url'])) {
            // Không dùng FILTER_SANITIZE_URL vì nó có thể thay đổi dấu gạch ngang
            $url = rtrim($_GET['url'], '/');
            // Chỉ remove các ký tự nguy hiểm
            $url = str_replace(['<', '>', '"', "'", '`'], '', $url);
            return explode('/', $url);
        }
        return [];
    }
}
