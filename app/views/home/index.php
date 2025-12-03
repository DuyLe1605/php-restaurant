<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Nhà hàng' ?></title>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Shadcn UI CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/shadcn.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: hsl(var(--background));
            color: hsl(var(--foreground));
        }
        
        /* Header */
        .header {
            background: hsl(var(--card));
            border-bottom: 1px solid hsl(var(--border));
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: hsl(var(--primary));
        }
        
        .logo i {
            font-size: 2rem;
        }
        
        .nav-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .btn {
            padding: 0.5rem 1.5rem;
            border-radius: var(--radius);
            border: none;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
        }
        
        .btn-primary:hover {
            background: hsl(var(--primary) / 0.9);
        }
        
        .btn-outline {
            background: transparent;
            color: hsl(var(--primary));
            border: 1px solid hsl(var(--border));
        }
        
        .btn-outline:hover {
            background: hsl(var(--accent));
        }
        
        /* User Menu */
        .user-menu {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .user-avatar {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            background: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.15s ease;
            border: 2px solid transparent;
        }
        
        .user-avatar:hover {
            background: hsl(var(--primary) / 0.9);
            border-color: hsl(var(--primary));
        }
        
        .user-name-text {
            font-size: 0.875rem;
            font-weight: 500;
            color: hsl(var(--foreground));
        }
        
        /* Dropdown */
        .dropdown {
            position: relative;
        }
        
        .dropdown-menu {
            position: absolute;
            top: calc(100% + 0.5rem);
            right: 0;
            background: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            min-width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.15s ease;
            z-index: 1000;
        }
        
        .dropdown.active .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            color: hsl(var(--foreground));
            font-size: 0.875rem;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        
        .dropdown-item:hover {
            background: hsl(var(--accent));
        }
        
        .dropdown-item i {
            font-size: 1rem;
            width: 1.25rem;
        }
        
        .dropdown-divider {
            height: 1px;
            background: hsl(var(--border));
            margin: 0.25rem 0;
        }
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }
        
        /* Hero Section */
        .hero {
            text-align: center;
            padding: 3rem 0;
            border-bottom: 1px solid hsl(var(--border));
            margin-bottom: 3rem;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: hsl(var(--foreground));
        }
        
        .hero p {
            font-size: 1.125rem;
            color: hsl(var(--muted-foreground));
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Section Title */
        .section-title {
            font-size: 1.875rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .section-title i {
            color: hsl(var(--primary));
        }
        
        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .menu-card {
            background: hsl(var(--card));
            border: 1px solid hsl(var(--border));
            border-radius: var(--radius);
            overflow: hidden;
            transition: all 0.15s ease;
            cursor: pointer;
        }
        
        .menu-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        
        .menu-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, hsl(var(--primary) / 0.1), hsl(var(--accent)));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: hsl(var(--primary) / 0.3);
        }
        
        .menu-body {
            padding: 1.25rem;
        }
        
        .menu-name {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: hsl(var(--foreground));
        }
        
        .menu-description {
            font-size: 0.875rem;
            color: hsl(var(--muted-foreground));
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .menu-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .menu-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: hsl(var(--primary));
        }
        
        .menu-category {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: hsl(var(--secondary));
            color: hsl(var(--secondary-foreground));
            border-radius: calc(var(--radius) - 2px);
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        /* Tables Grid */
        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }
        
        .table-card {
            background: hsl(var(--card));
            border: 2px solid hsl(var(--border));
            border-radius: var(--radius);
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        
        .table-card:hover {
            border-color: hsl(var(--primary));
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .table-card.available {
            border-color: hsl(142.1 76.2% 36.3%);
        }
        
        .table-card.available:hover {
            background: hsl(142.1 76.2% 36.3% / 0.1);
        }
        
        .table-card.occupied {
            background: hsl(var(--muted));
            border-color: hsl(var(--muted-foreground) / 0.3);
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        .table-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .table-card.available .table-icon {
            color: hsl(142.1 76.2% 36.3%);
        }
        
        .table-card.occupied .table-icon {
            color: hsl(var(--muted-foreground));
        }
        
        .table-name {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .table-status {
            font-size: 0.875rem;
            color: hsl(var(--muted-foreground));
        }
        
        .table-card.available .table-status {
            color: hsl(142.1 76.2% 36.3%);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: hsl(var(--muted-foreground));
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
            opacity: 0.5;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .menu-grid {
                grid-template-columns: 1fr;
            }
            
            .tables-grid {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-container">
            <div class="logo">
                <i class="bi bi-shop"></i>
                <span>Nhà Hàng</span>
            </div>
            
            <div class="nav-actions">
                <?php if (isset($currentUser)): ?>
                    <!-- User đã đăng nhập -->
                    <a href="<?= BASE_URL ?>/admin/dashboard" class="btn btn-primary">
                        <i class="bi bi-speedometer2"></i>
                        Trang quản trị
                    </a>
                    
                    <div class="user-menu">
                        <span class="user-name-text"><?= htmlspecialchars($currentUser['fullname']) ?></span>
                        <div class="dropdown">
                            <button class="user-avatar" onclick="toggleUserDropdown(event)">
                                <?= strtoupper(substr($currentUser['fullname'], 0, 1)) ?>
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
                <?php else: ?>
                    <!-- Chưa đăng nhập -->
                    <a href="<?= BASE_URL ?>/auth/login" class="btn btn-outline">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Đăng nhập (Quản lý)
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="container">
        <!-- Hero -->
        <div class="hero">
            <h1>🍽️ Chào mừng đến nhà hàng</h1>
            <p>Khám phá thực đơn phong phú và đặt bàn ngay hôm nay!</p>
        </div>
        
        <!-- Menu Section -->
        <section>
            <h2 class="section-title">
                <i class="bi bi-egg-fried"></i>
                Thực đơn
            </h2>
            
            <?php if (!empty($menuItems)): ?>
                <div class="menu-grid">
                    <?php foreach ($menuItems as $item): ?>
                        <div class="menu-card">
                            <div class="menu-image">
                                <i class="bi bi-egg-fried"></i>
                            </div>
                            <div class="menu-body">
                                <h3 class="menu-name"><?= htmlspecialchars($item['name']) ?></h3>
                                <p class="menu-description">
                                    <?= htmlspecialchars($item['description'] ?? 'Món ăn đặc biệt của nhà hàng') ?>
                                </p>
                                <div class="menu-footer">
                                    <span class="menu-price">
                                        <?= number_format($item['price'], 0, ',', '.') ?>đ
                                    </span>
                                    <span class="menu-category">
                                        <?= htmlspecialchars($item['category'] ?? 'Món chính') ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Chưa có món ăn nào trong thực đơn</p>
                </div>
            <?php endif; ?>
        </section>
        
        <!-- Tables Section - HIDDEN: Khách sẽ đặt món qua QR code tại bàn -->
        <!-- 
        <section>
            <h2 class="section-title">
                <i class="bi bi-table"></i>
                Chọn bàn
            </h2>
            
            <?php if (!empty($tables)): ?>
                <div class="tables-grid">
                    <?php foreach ($tables as $table): ?>
                        <div class="table-card available" onclick="selectTable(<?= $table['id'] ?>)">
                            <div class="table-icon">
                                <i class="bi bi-table"></i>
                            </div>
                            <div class="table-name"><?= htmlspecialchars($table['name']) ?></div>
                            <div class="table-status">Còn trống</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Hiện tại không có bàn trống</p>
                </div>
            <?php endif; ?>
        </section>
        -->
    </main>
    
    <!-- Validation & Dialog JS -->
    <script src="<?= BASE_URL ?>/public/js/validation.js"></script>
    
    <script>
        const BASE_URL = '<?= BASE_URL ?>';
        
        // Toggle user dropdown
        function toggleUserDropdown(event) {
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
        
        // Select table function
        function selectTable(tableId) {
            dialog.info('Chức năng đặt bàn đang được phát triển. Bàn ID: ' + tableId, {
                title: 'Thông báo'
            });
        }
    </script>
</body>
</html>
