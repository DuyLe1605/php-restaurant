<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> - Restaurant Management</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/shadcn.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/dashboard.css">
</head>
<body>
    <!-- Sidebar Toggle Button (outside sidebar) -->
    <button class="sidebar-toggle-btn" id="sidebarToggleBtn" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="bi bi-shop"></i>
                <span>Restaurant</span>
            </div>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-section-title">Menu</div>
                
                <a href="<?= BASE_URL ?>/admin/dashboard" class="menu-item <?= $active_menu === 'dashboard' ? 'active' : '' ?>" data-tooltip="Dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="<?= BASE_URL ?>/admin/ingredient" class="menu-item <?= $active_menu === 'ingredient' ? 'active' : '' ?>" data-tooltip="Nguyên liệu">
                    <i class="bi bi-box-seam"></i>
                    <span>Nguyên liệu</span>
                </a>
                
                <a href="<?= BASE_URL ?>/admin/menuitem" class="menu-item <?= $active_menu === 'menuitem' ? 'active' : '' ?>" data-tooltip="Món ăn">
                    <i class="bi bi-egg-fried"></i>
                    <span>Món ăn</span>
                </a>
                
                <a href="<?= BASE_URL ?>/admin/inventory-in" class="menu-item <?= $active_menu === 'inventory-in' ? 'active' : '' ?>" data-tooltip="Nhập kho">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Nhập kho</span>
                </a>
                
                <a href="<?= BASE_URL ?>/admin/inventory-out" class="menu-item <?= $active_menu === 'inventory-out' ? 'active' : '' ?>" data-tooltip="Xuất kho">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Xuất kho</span>
                </a>
                
                <a href="<?= BASE_URL ?>/admin/table" class="menu-item <?= $active_menu === 'table' ? 'active' : '' ?>" data-tooltip="Quản lý bàn">
                    <i class="bi bi-table"></i>
                    <span>Quản lý bàn</span>
                </a>
                
                <a href="<?= BASE_URL ?>/admin/order" class="menu-item <?= $active_menu === 'order' ? 'active' : '' ?>" data-tooltip="Đơn hàng">
                    <i class="bi bi-receipt"></i>
                    <span>Đơn hàng</span>
                </a>
                
                <a href="<?= BASE_URL ?>/admin/expense" class="menu-item <?= $active_menu === 'expense' ? 'active' : '' ?>" data-tooltip="Chi phí">
                    <i class="bi bi-cash-stack"></i>
                    <span>Chi phí</span>
                </a>
                
                <a href="<?= BASE_URL ?>/admin/report" class="menu-item <?= $active_menu === 'report' ? 'active' : '' ?>" data-tooltip="Báo cáo">
                    <i class="bi bi-graph-up"></i>
                    <span>Báo cáo</span>
                </a>
                
                <a href="<?= BASE_URL ?>/admin/user" class="menu-item <?= $active_menu === 'user' ? 'active' : '' ?>" data-tooltip="Người dùng">
                    <i class="bi bi-people"></i>
                    <span>Người dùng</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="navbar-title"><?= $page_title ?? 'Dashboard' ?></div>
            
            <div class="navbar-actions">
                <div class="user-menu">
                    <span class="user-name"><?= $user['fullname'] ?></span>
                    <div class="dropdown">
                        <button class="user-avatar" onclick="toggleDropdown(event)">
                            <?= strtoupper(substr($user['fullname'], 0, 1)) ?>
                        </button>
                        <div class="dropdown-menu" id="userDropdown">
                            <button class="dropdown-item" onclick="window.location.href='<?= BASE_URL ?>/admin/dashboard'">
                                <i class="bi bi-speedometer2"></i>
                                <span>Dashboard</span>
                            </button>
                            <button class="dropdown-item" onclick="alert('Chức năng đang phát triển')">
                                <i class="bi bi-person"></i>
                                <span>Thông tin</span>
                            </button>
                            <button class="dropdown-item" onclick="alert('Chức năng đang phát triển')">
                                <i class="bi bi-gear"></i>
                                <span>Cài đặt</span>
                            </button>
                            <div class="dropdown-divider"></div>
                            <button class="dropdown-item" onclick="logout()">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Đăng xuất</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Content Area -->
        <div class="content-area">
            <?php include $content_view; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Validation & Dialog JS -->
    <script src="<?= BASE_URL ?>/public/js/validation.js"></script>
    
    <script>
        const BASE_URL = '<?= BASE_URL ?>';
        
        // Toggle sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const mainContent = document.getElementById('mainContent');
            
            // Check if mobile view
            if (window.innerWidth <= 768) {
                // Mobile: Toggle mobile-open class
                sidebar.classList.toggle('mobile-open');
                
                // Update icon for mobile
                const icon = toggleBtn.querySelector('i');
                if (sidebar.classList.contains('mobile-open')) {
                    icon.className = 'bi bi-x';
                } else {
                    icon.className = 'bi bi-list';
                }
            } else {
                // Desktop: Toggle collapsed class
                sidebar.classList.toggle('collapsed');
                
                // Update icon for desktop
                const icon = toggleBtn.querySelector('i');
                if (sidebar.classList.contains('collapsed')) {
                    icon.className = 'bi bi-chevron-right';
                } else {
                    icon.className = 'bi bi-list';
                }
                
                // Save state to localStorage
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            }
        }
        
        // Toggle dropdown
        function toggleDropdown(event) {
            event.stopPropagation();
            const dropdown = event.target.closest('.dropdown');
            dropdown.classList.toggle('active');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            const dropdown = document.querySelector('.dropdown');
            if (dropdown && !dropdown.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });
        
        // Logout function
        function logout() {
            if (confirm('Bạn có chắc chắn muốn đăng xuất?')) {
                // Clear localStorage
                localStorage.removeItem('jwt_token');
                localStorage.removeItem('user');
                
                // Clear cookie
                document.cookie = 'jwt_token=; path=/; expires=Thu, 01 Jan 1970 00:00:01 GMT;';
                
                // Redirect to logout endpoint
                window.location.href = BASE_URL + '/auth/logout';
            }
        }
        
        // Verify token on page load
        const token = localStorage.getItem('jwt_token');
        if (!token) {
            window.location.href = `${BASE_URL}/auth/login`;
        }
        
        // Don't restore sidebar state - always start expanded
        // User can collapse manually if needed
        
        // Handle window resize for mobile
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                const sidebar = document.getElementById('sidebar');
                const toggleBtn = document.getElementById('sidebarToggleBtn');
                const icon = toggleBtn.querySelector('i');
                
                if (window.innerWidth > 768) {
                    // Switch to desktop mode
                    sidebar.classList.remove('mobile-open');
                    
                    // Update icon based on collapsed state
                    if (sidebar.classList.contains('collapsed')) {
                        icon.className = 'bi bi-chevron-right';
                    } else {
                        icon.className = 'bi bi-list';
                    }
                } else {
                    // Switch to mobile mode
                    sidebar.classList.remove('collapsed');
                    icon.className = 'bi bi-list';
                }
            }, 250);
        });
    </script>
</body>
</html>
